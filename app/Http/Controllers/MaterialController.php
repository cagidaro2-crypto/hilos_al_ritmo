<?php

namespace App\Http\Controllers;

use App\Enums\EstadoInventario;
use App\Enums\UnidadBase;
use App\Enums\UnidadMedida;
use App\Http\Requests\MaterialRequest;
use App\Models\Categoria;
use App\Models\Color;
use App\Models\Material;
use App\Models\Proveedor;
use App\Models\TipoAccesorio;
use App\Services\MaterialService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MaterialController extends Controller
{
    private const CAMPOS_APARTE = ['foto', 'existencia_inicial', 'unidad_inicial'];

    public function __construct(private MaterialService $servicio) {}

    public function index(Request $request): View
    {
        $estado = EstadoInventario::tryFrom((string) $request->query('estado'));

        return view('materiales.index', [
            'materiales' => Material::with(['categoria', 'color'])
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->whereAny(['codigo', 'nombre', 'descripcion'], 'like', "%{$texto}%"))
                ->when($request->integer('categoria'), fn ($query, $id) => $query->where('categoria_id', $id))
                ->when($request->integer('color'), fn ($query, $id) => $query->where('color_id', $id))
                ->when($estado, fn ($query) => $query->conEstado($estado))
                ->latest('id')
                ->paginate(12)
                ->withQueryString(),
            'categorias' => Categoria::orderBy('nombre')->pluck('nombre', 'id'),
            'colores' => Color::orderBy('nombre')->pluck('nombre', 'id'),
            'estados' => collect(EstadoInventario::cases())->mapWithKeys(fn ($caso) => [$caso->value => $caso->etiqueta()]),
        ]);
    }

    public function create(): View
    {
        return $this->formulario(new Material);
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        $this->servicio->crear(
            $request->safe()->except(self::CAMPOS_APARTE),
            $request->validated('existencia_inicial'),
            UnidadMedida::tryFrom((string) $request->validated('unidad_inicial')),
            $request->file('foto'),
            $request->user(),
        );

        return redirect()->route('materiales.index')->with('exito', 'El material se guardó.');
    }

    public function show(Material $material): View
    {
        return view('materiales.show', [
            'material' => $material->load(['categoria', 'color', 'tipoAccesorio', 'proveedor']),
            'movimientos' => $material->movimientos()->with('usuario')->latest('fecha')->latest('id')->paginate(15),
            'unidades' => collect($material->unidad_base->unidadesPermitidas())
                ->reject(fn (UnidadMedida $unidad) => $unidad === UnidadMedida::Rollo && $material->cm_por_rollo === null)
                ->mapWithKeys(fn (UnidadMedida $unidad) => [$unidad->value => $unidad->etiqueta()]),
        ]);
    }

    public function edit(Material $material): View
    {
        return $this->formulario($material);
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        $this->servicio->actualizar($material, $request->safe()->except(self::CAMPOS_APARTE), $request->file('foto'));

        return redirect()->route('materiales.show', $material)->with('exito', 'Los cambios se guardaron.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $respuesta = $this->eliminarSinUso($material, ['movimientos', 'detallesCompra', 'disenos'], 'materiales.index');

        if (! $material->exists && $material->foto !== null) {
            Storage::disk('public')->delete($material->foto);
        }

        return $respuesta;
    }

    private function formulario(Material $material): View
    {
        return view('materiales.formulario', [
            'material' => $material,
            'categorias' => Categoria::orderBy('nombre')->pluck('nombre', 'id'),
            'colores' => Color::orderBy('nombre')->pluck('nombre', 'id'),
            'tipos' => TipoAccesorio::orderBy('nombre')->pluck('nombre', 'id'),
            'proveedores' => Proveedor::orderBy('nombre')->pluck('nombre', 'id'),
            'bases' => collect(UnidadBase::cases())->mapWithKeys(fn ($caso) => [$caso->value => $caso->etiqueta()]),
            'unidades' => UnidadMedida::opciones(),
        ]);
    }
}
