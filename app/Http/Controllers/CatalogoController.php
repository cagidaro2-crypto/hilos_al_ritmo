<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Listas sencillas que solo tienen nombre. Cada una define su modelo, su ruta y sus textos.
 */
abstract class CatalogoController extends Controller
{
    /** @var class-string<Model> */
    protected string $modelo;

    protected string $ruta;

    protected string $relacion;

    protected string $titulo;

    protected string $singular;

    protected string $descripcion;

    /** @var array<string, string> */
    protected array $pestanas;

    protected bool $conEstado = false;

    public function index(): View
    {
        return view('catalogos.index', [
            'registros' => $this->modelo::withCount("{$this->relacion} as usos")->orderBy('nombre')->paginate(15),
            ...$this->textos(),
        ]);
    }

    public function create(): View
    {
        return view('catalogos.formulario', ['registro' => new $this->modelo, ...$this->textos()]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->guardar($request, new $this->modelo);
    }

    public function edit(int $id): View
    {
        return view('catalogos.formulario', ['registro' => $this->modelo::findOrFail($id), ...$this->textos()]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return $this->guardar($request, $this->modelo::findOrFail($id));
    }

    public function destroy(int $id): RedirectResponse
    {
        return $this->eliminarSinUso($this->modelo::findOrFail($id), [$this->relacion], "{$this->ruta}.index");
    }

    private function guardar(Request $request, Model $registro): RedirectResponse
    {
        $registro->fill($request->validate([
            'nombre' => ['required', 'string', 'max:60', Rule::unique($registro->getTable())->ignore($registro)],
            ...($this->conEstado ? ['activo' => ['required', 'boolean']] : []),
        ]))->save();

        return redirect()->route("{$this->ruta}.index")->with('exito', 'El registro se guardó.');
    }

    /**
     * @return array<string, mixed>
     */
    private function textos(): array
    {
        return [
            'ruta' => $this->ruta,
            'titulo' => $this->titulo,
            'singular' => $this->singular,
            'descripcion' => $this->descripcion,
            'pestanas' => $this->pestanas,
            'conEstado' => $this->conEstado,
        ];
    }
}
