<?php

namespace Tests\Feature;

use App\Models\CategoriaGasto;
use App\Models\Cliente;
use App\Models\Gasto;
use App\Models\Material;
use App\Models\MetodoPago;
use App\Models\Produccion;
use App\Models\ProductoTerminado;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_cifras_salen_de_la_base_de_datos_e_ignoran_lo_anulado(): void
    {
        $admin = User::factory()->administrador()->create();
        $hilo = Material::factory()->create(['nombre' => 'Hilo lila', 'existencia' => 50]);
        Material::factory()->create(['existencia' => 0]);
        $producto = ProductoTerminado::factory()->create(['existencia' => 3]);

        $produccion = Produccion::create(['numero' => 'P-1', 'diseno_id' => $producto->diseno_id, 'user_id' => $admin->id, 'fecha' => now(), 'cantidad' => 5]);
        $produccion->detalles()->create(['material_id' => $hilo->id, 'cantidad' => 1350, 'costo_unitario' => 5, 'subtotal' => 6750]);

        $base = ['cliente_id' => Cliente::factory()->create()->id, 'metodo_pago_id' => MetodoPago::create(['nombre' => 'Efectivo'])->id, 'user_id' => $admin->id, 'fecha' => now()];
        Venta::create([...$base, 'numero' => 'V-1', 'total' => 24000])
            ->detalles()->create(['producto_terminado_id' => $producto->id, 'cantidad' => 2, 'precio_unitario' => 12000, 'costo_unitario' => 4000, 'subtotal' => 24000]);
        Venta::create([...$base, 'numero' => 'V-2', 'total' => 99000, 'estado' => 'anulada'])
            ->detalles()->create(['producto_terminado_id' => $producto->id, 'cantidad' => 1, 'precio_unitario' => 99000, 'costo_unitario' => 4000, 'subtotal' => 99000]);
        Gasto::create(['categoria_gasto_id' => CategoriaGasto::create(['nombre' => 'Empaques'])->id, 'user_id' => $admin->id, 'descripcion' => 'Bolsas', 'valor' => 3000, 'fecha' => now()]);

        $vista = $this->actingAs($admin)->get(route('inicio'))->assertOk()->assertSee('$ 13.000');

        $this->assertSame('13000.00', $vista->viewData('finanzas')['neta']);
        $this->assertSame(1, $vista->viewData('finanzas')['ventas']);
        $this->assertSame(['total' => 2, 'disponibles' => 1, 'bajos' => 1, 'agotados' => 1], $vista->viewData('materiales'));
        $this->assertSame(['disenos' => 1, 'producidas' => 5, 'disponibles' => 3], $vista->viewData('manillas'));
        $this->assertCount(6, $vista->viewData('ventasPorMes'));
        $this->assertSame(24000.0, $vista->viewData('ventasPorMes')[5]['valor']);
        $this->assertSame([['etiqueta' => 'Hilo lila', 'valor' => 13.5]], $vista->viewData('hilos'));
    }

    public function test_quien_no_tiene_permiso_no_ve_las_ganancias(): void
    {
        $this->actingAs(User::factory()->create())->get(route('inicio'))->assertOk()->assertDontSee('Ganancia neta')->assertViewHas('finanzas', null);
    }
}
