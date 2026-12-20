<?php

namespace Tests\Feature;

use App\Enums\Reporte;
use App\Enums\TipoMovimiento;
use App\Models\CategoriaGasto;
use App\Models\Cliente;
use App\Models\Diseno;
use App\Models\Gasto;
use App\Models\MetodoPago;
use App\Models\ProductoTerminado;
use App\Models\User;
use App\Models\Venta;
use App\Services\GananciaService;
use App\Services\ProductoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class VentaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private ProductoTerminado $producto;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->administrador()->create();
        $this->actingAs($this->admin);
        $this->producto = ProductoTerminado::factory()->for(Diseno::factory()->state(['nombre' => 'Trenza lila']))->create();
        $this->ingresar(10, '2000');
    }

    private function ingresar(int $cantidad, string $costo): void
    {
        app(ProductoService::class)->mover($this->producto, TipoMovimiento::Ajuste, $cantidad, $this->admin, $costo);
    }

    /**
     * @param  array<string, mixed>  $linea
     * @return array<string, mixed>
     */
    private function datos(array $linea = []): array
    {
        return [
            'cliente_id' => Cliente::factory()->create()->id,
            'metodo_pago_id' => MetodoPago::firstOrCreate(['nombre' => 'Efectivo'])->id,
            'detalles' => [['producto_terminado_id' => $this->producto->id, 'cantidad' => 3, 'precio_unitario' => '12000', ...$linea]],
        ];
    }

    public function test_vender_descuenta_manillas_y_conserva_el_costo_historico(): void
    {
        $this->post(route('ventas.store'), $this->datos(['descuento' => '1000']))->assertSessionHasNoErrors();
        $venta = Venta::sole();
        $this->assertSame(['VEN-0001', '36000.00', '1000.00', '35000.00'], [$venta->numero, $venta->subtotal, $venta->descuento, $venta->total]);
        $this->assertSame(7, $this->producto->refresh()->existencia);

        // Un costo mayor después de la venta no cambia su ganancia.
        $this->ingresar(7, '8000');
        Gasto::create(['categoria_gasto_id' => CategoriaGasto::create(['nombre' => 'Empaques'])->id, 'user_id' => $this->admin->id, 'descripcion' => 'Bolsas', 'valor' => '4000', 'fecha' => now()]);

        $this->assertSame(
            ['ventas' => 1, 'ingresos' => '35000.00', 'costo' => '6000.00', 'bruta' => '29000.00', 'gastos' => '4000.00', 'neta' => '25000.00'],
            app(GananciaService::class)->resumen(),
        );
        $this->get(route('ganancias.index'))->assertOk()->assertSee('$ 25.000');
        $this->get(route('inicio'))->assertOk()->assertSee('$ 25.000');
        $this->get(route('ventas.show', $venta))->assertOk()->assertSee('$ 29.000');
    }

    public function test_no_se_vende_mas_de_lo_que_hay_ni_el_mismo_producto_dos_veces(): void
    {
        $this->post(route('ventas.store'), $this->datos(['cantidad' => 11]))->assertSessionHasErrors(['detalles.0.cantidad' => 'Solo hay 10.']);
        $datos = $this->datos(['cantidad' => 6]);
        $datos['detalles'][] = $datos['detalles'][0];
        $this->post(route('ventas.store'), $datos)->assertSessionHasErrors('detalles.0.producto_terminado_id');

        $this->assertSame([0, 10], [Venta::count(), $this->producto->refresh()->existencia]);
    }

    public function test_anular_una_venta_devuelve_las_manillas_y_quita_el_ingreso(): void
    {
        $this->post(route('ventas.store'), $this->datos());
        $venta = Venta::sole();

        $this->post(route('ventas.anular', $venta))->assertSessionHas('exito');
        $this->post(route('ventas.anular', $venta))->assertSessionHas('error');

        $this->assertSame([10, '2000.000000'], [$this->producto->refresh()->existencia, $this->producto->costo_promedio]);
        $this->assertSame('0.00', app(GananciaService::class)->resumen()['ingresos']);
    }

    public function test_los_descuentos_piden_permiso(): void
    {
        $persona = User::factory()->create();
        $persona->permisos()->create(['clave' => 'ventas', 'descripcion' => 'Ventas']);
        $this->actingAs($persona->fresh());

        $this->post(route('ventas.store'), $this->datos(['descuento' => '1']))->assertSessionHasErrors('detalles.0.descuento');
        $this->post(route('ventas.store'), $this->datos(['precio_unitario' => '11999']))->assertSessionHasErrors('detalles.0.precio_unitario');
        $this->post(route('ventas.store'), $this->datos())->assertSessionHasNoErrors();
        $this->get(route('ventas.show', Venta::sole()))->assertOk()->assertDontSee('Ganancia bruta');
        $this->get(route('ganancias.index'))->assertForbidden();
    }

    public function test_los_gastos_y_catalogos_se_administran(): void
    {
        $this->post(route('categorias-gasto.store'), ['nombre' => 'Empaques'])->assertSessionHasNoErrors();
        $this->post(route('categorias-gasto.store'), ['nombre' => 'Empaques'])->assertSessionHasErrors('nombre');
        $categoria = CategoriaGasto::sole();
        $datos = ['categoria_gasto_id' => $categoria->id, 'descripcion' => 'Bolsas', 'valor' => '4000', 'fecha' => now()->toDateString()];
        $this->post(route('gastos.store'), $datos)->assertSessionHasNoErrors();
        $this->get(route('gastos.index', ['desde' => 'mal']))->assertOk()->assertSee('Bolsas');
        $this->put(route('gastos.update', Gasto::sole()), [...$datos, 'valor' => '5000'])->assertSessionHasNoErrors();
        $this->assertSame('5000.00', Gasto::sole()->valor);
        $this->delete(route('categorias-gasto.destroy', $categoria))->assertSessionHas('error');

        $metodo = MetodoPago::create(['nombre' => 'Nequi']);
        $this->put(route('metodos-pago.update', $metodo), ['nombre' => 'Nequi', 'activo' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($metodo->refresh()->activo);
    }

    public function test_todos_los_reportes_abren_y_se_exportan(): void
    {
        $this->post(route('ventas.store'), $this->datos());

        foreach (Reporte::cases() as $reporte) {
            $this->get(route('reportes.show', $reporte))->assertOk()->assertSee($reporte->titulo());
            $this->get(route('reportes.imprimir', $reporte))->assertOk();
            $this->get(route('reportes.excel', $reporte))->assertOk()->assertDownload();
        }

        $this->get(route('reportes.show', [Reporte::Ventas, 'buscar' => 'no existe']))->assertSee('No hay datos');
        $this->get(route('reportes.show', [Reporte::Ventas, 'desde' => '2020-01-01', 'hasta' => '2020-01-31']))->assertSee('No hay datos');

        $zip = new ZipArchive;
        $zip->open($this->get(route('reportes.excel', Reporte::Ventas))->baseResponse->getFile()->getPathname());
        $hoja = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
        $this->assertSame('36000.00', (string) $hoja->sheetData->row[3]->c[7]->v);
        $zip->close();
    }

    public function test_los_reportes_ocultan_costos_sin_permiso(): void
    {
        $persona = User::factory()->create();
        $persona->permisos()->create(['clave' => 'reportes', 'descripcion' => 'Reportes']);
        $this->actingAs($persona->fresh());

        $this->get(route('reportes.show', Reporte::Terminados))->assertOk()->assertSee('Trenza lila')->assertDontSee('$ 20.000');
        $this->get(route('reportes.excel', Reporte::Costos))->assertForbidden();
        $this->get(route('reportes.index'))->assertOk()->assertDontSee('Costos de producción');
    }
}
