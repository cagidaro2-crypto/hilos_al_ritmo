<?php

namespace App\Http\Controllers;

use App\Enums\EstadoRegistro;
use App\Enums\UnidadBase;
use App\Http\Requests\DisenoRequest;
use App\Models\CategoriaDiseno;
use App\Models\Diseno;
use App\Models\Material;
use App\Services\DisenoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisenoController extends Controller
{
    private const CAMPOS = ['nombre', 'categoria_diseno_id', 'descripcion', 'tecnica', 'precio_sugerido', 'estado'];

    public function __construct(private DisenoService $servicio) {}

    public function index(Request $request): View
    {
        return view('disenos.index', [
            'disenos' => Diseno::with(['categoria', 'fotos', 'materiales.material.color'])
                ->when($request->string('buscar')->trim()->value(), fn ($query, $texto) => $query->whereAny(['codigo', 'nombre', 'tecnica'], 'like', "%{$texto}%"))
                ->when($request->integer('categoria'), fn ($query, $id) => $query->where('categoria_diseno_id', $id))
                ->when(EstadoRegistro::tryFrom((string) $request->query('estado')), fn ($query, $estado) => $query->where('estado', $estado))
                ->latest('id')
                ->paginate(12)
                ->withQueryString(),
            'categorias' => CategoriaDiseno::orderBy('nombre')->pluck('nombre', 'id'),
            'servicio' => $this->servicio,
        ]);
    }

    /**
     * Con ?plantilla=ID el formulario llega lleno con otro diseño. Las fotos no se copian.
     */
    public function create(Request $request): View
    {
        $plantilla = Diseno::with('materiales')->find($request->integer('plantilla'));

        if ($plantilla === null) {
            return $this->formulario(new Diseno);
        }

        $diseno = $plantilla->replicate(['codigo']);
        $diseno->nombre = "{$plantilla->nombre} (copia)";
        $diseno->setRelation('materiales', $plantilla->materiales);

        return $this->formulario($diseno);
    }

    public function store(DisenoRequest $request): RedirectResponse
    {
        $this->guardar($request, new Diseno);

        return redirect()->route('disenos.index')->with('exito', 'El diseño se guardó.');
    }

    public function show(Diseno $diseno): View
    {
        return view('disenos.show', [
            'diseno' => $diseno->load(['categoria', 'fotos', 'materiales.material.color', 'productoTerminado']),
            'costo' => $this->servicio->costoEstimado($diseno),
            'producciones' => $diseno->producciones()->latest('fecha')->limit(10)->get(),
        ]);
    }

    public function edit(Diseno $diseno): View
    {
        return $this->formulario($diseno->load(['materiales', 'fotos']));
    }

    public function update(DisenoRequest $request, Diseno $diseno): RedirectResponse
    {
        $this->guardar($request, $diseno);

        return redirect()->route('disenos.show', $diseno)->with('exito', 'Los cambios se guardaron.');
    }

    public function destroy(Diseno $diseno): RedirectResponse
    {
        if (! $this->servicio->eliminar($diseno)) {
            return back()->with('error', 'No se puede eliminar porque ya tiene historial. Puedes marcarlo como inactivo.');
        }

        return redirect()->route('disenos.index')->with('exito', 'El diseño se eliminó.');
    }

    /**
     * Costo de los materiales mientras se llena el formulario.
     */
    public function costo(Request $request): View
    {
        $lineas = collect($request->array('materiales'))->filter(fn ($linea) => is_array($linea));
        $materiales = Material::findMany($lineas->pluck('material_id')->filter(fn ($id) => is_numeric($id)))->keyBy('id');
        $consumos = $lineas->map(function (array $linea) use ($materiales): ?array {
            $material = $materiales[$linea['material_id'] ?? 0] ?? null;
            $cantidad = $linea['cantidad'] ?? null;
            $medida = $material?->unidad_base === UnidadBase::Unidad ? '1' : ($linea['medida'] ?? null);

            return $material && $this->esDecimal($cantidad) && $this->esDecimal($medida) ? [$material, bcmul($cantidad, $medida, 2)] : null;
        })->filter();

        return view('disenos.costo', ['costo' => $this->servicio->costo($consumos)]);
    }

    private function esDecimal(mixed $valor): bool
    {
        return is_string($valor) && preg_match('/^\d{1,9}(\.\d{1,2})?$/', $valor) === 1;
    }

    private function guardar(DisenoRequest $request, Diseno $diseno): void
    {
        $this->servicio->guardar(
            $diseno,
            $request->safe()->only(self::CAMPOS),
            $request->materiales(),
            array_filter($request->file('fotos', [])),
            array_map(intval(...), $request->validated('quitar_fotos') ?? []),
        );
    }

    private function formulario(Diseno $diseno): View
    {
        $materiales = Material::orderBy('nombre')->get();

        return view('disenos.formulario', [
            'diseno' => $diseno,
            'categorias' => CategoriaDiseno::orderBy('nombre')->pluck('nombre', 'id'),
            'materiales' => $materiales->mapWithKeys(fn (Material $material) => [$material->id => "{$material->nombre} ({$material->codigo})"]),
            'valores' => $materiales->where('unidad_base', UnidadBase::Unidad)->mapWithKeys(fn (Material $material) => [$material->id => ['medida' => 1]]),
        ]);
    }
}
