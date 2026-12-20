<?php

namespace Tests\Feature;

use App\Enums\EstadoOperacion;
use App\Models\CategoriaDiseno;
use App\Models\Compra;
use App\Models\Diseno;
use App\Models\Material;
use App\Models\Produccion;
use App\Models\ProductoTerminado;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProduccionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->administrador()->create());
    }

    private function comprar(Material $material, string $cantidad, string $precio, string $unidad = 'm', string $accion = 'confirmar'): Compra
    {
        $this->post(route('compras.store'), [
            'proveedor_id' => Proveedor::factory()->create()->id, 'fecha' => now()->toDateString(), 'accion' => $accion,
            'detalles' => [3 => ['material_id' => $material->id, 'cantidad' => $cantidad, 'unidad' => $unidad, 'precio_unitario' => $precio]],
        ])->assertSessionHasNoErrors();

        return Compra::latest('id')->first();
    }

    /**
     * @param  array<int, array<string, mixed>>  $materiales
     * @param  array<string, mixed>  $extra
     */
    private function disenar(array $materiales, array $extra = []): Diseno
    {
        $this->post(route('disenos.store'), [
            'nombre' => 'Trenza lila', 'categoria_diseno_id' => CategoriaDiseno::factory()->create()->id, 'precio_sugerido' => '12000',
            'estado' => 'activo', 'materiales' => $materiales, ...$extra,
        ])->assertSessionHasNoErrors();

        return Diseno::latest('id')->first();
    }

    public function test_una_compra_entra_al_inventario_solo_al_confirmarla(): void
    {
        $material = Material::factory()->create();
        $compra = $this->comprar($material, '5.57', '500', accion: 'borrador');
        $this->assertSame('0.00', $material->refresh()->existencia);

        $this->post(route('compras.confirmar', $compra))->assertSessionHas('exito');
        $this->post(route('compras.confirmar', $compra))->assertSessionHas('error');

        $this->assertSame(['557.00', '5.000000'], [$material->refresh()->existencia, $material->costo_promedio]);
        $this->assertSame(['COM-0001', '2785.00'], [$compra->refresh()->numero, $compra->total]);
        $this->get(route('compras.edit', $compra))->assertForbidden();
        $this->delete(route('compras.destroy', $compra))->assertSessionHas('error');
        $this->get(route('compras.show', $compra))->assertOk()->assertSee('557 cm');
    }

    public function test_el_costo_es_promedio_y_anular_una_compra_lo_restaura(): void
    {
        $material = Material::factory()->create();
        $this->comprar($material, '1', '500');
        $segunda = $this->comprar($material, '3', '900');
        $this->assertSame(['400.00', '8.000000'], [$material->refresh()->existencia, $material->costo_promedio]);

        $this->post(route('compras.anular', $segunda))->assertSessionHas('exito');

        $this->assertSame(['100.00', '5.000000'], [$material->refresh()->existencia, $material->costo_promedio]);
    }

    public function test_rechaza_una_unidad_que_no_corresponde_al_material(): void
    {
        $this->post(route('compras.store'), [
            'proveedor_id' => Proveedor::factory()->create()->id, 'fecha' => now()->toDateString(), 'accion' => 'confirmar',
            'detalles' => [['material_id' => Material::factory()->create()->id, 'cantidad' => '1', 'unidad' => 'unidad', 'precio_unitario' => '1']],
        ])->assertSessionHasErrors('detalles.0.unidad');

        $this->assertSame(0, Compra::count());
    }

    public function test_un_diseno_guarda_hasta_tres_fotos_y_permite_cambiarlas(): void
    {
        Storage::fake('public');
        $material = Material::factory()->create();
        $foto = fn (): UploadedFile => UploadedFile::fake()->image('manilla.jpg');
        $diseno = $this->disenar([['material_id' => $material->id, 'cantidad' => 3, 'medida' => '90']], ['fotos' => [1 => $foto(), 2 => $foto(), 3 => $foto()]]);
        $this->assertCount(3, $diseno->fotos);
        $this->assertSame('DIS-0001', $diseno->codigo);

        $datos = ['nombre' => 'Trenza lila', 'categoria_diseno_id' => $diseno->categoria_diseno_id, 'precio_sugerido' => '12000', 'estado' => 'activo', 'materiales' => [['material_id' => $material->id, 'cantidad' => 3, 'medida' => '90']]];
        $this->put(route('disenos.update', $diseno), [...$datos, 'fotos' => [4 => $foto()]])->assertSessionHasErrors('fotos');
        $this->put(route('disenos.update', $diseno), [...$datos, 'fotos' => [1 => $foto()], 'quitar_fotos' => [3]])->assertSessionHasNoErrors();

        $this->assertSame([1, 2], $diseno->fotos()->pluck('orden')->all());
        $this->assertCount(2, Storage::disk('public')->allFiles('disenos'));

        $this->delete(route('disenos.destroy', $diseno))->assertSessionHas('exito');
        $this->assertSame([], Storage::disk('public')->allFiles('disenos'));
    }

    public function test_el_diseno_conserva_el_orden_de_los_colores_y_sirve_de_plantilla(): void
    {
        [$lila, $negro] = Material::factory()->count(2)->create();
        $diseno = $this->disenar([
            5 => ['material_id' => $negro->id, 'cantidad' => 2, 'medida' => '80'],
            1 => ['material_id' => $lila->id, 'cantidad' => 3, 'medida' => '90'],
        ]);

        $this->assertSame([$negro->id, $lila->id], $diseno->materiales->pluck('material_id')->all());
        $this->get(route('disenos.create', ['plantilla' => $diseno->id]))->assertOk()->assertSee('Trenza lila (copia)');
        $this->get(route('disenos.costo', ['materiales' => [['material_id' => $lila->id, 'cantidad' => '3', 'medida' => '90']]]))->assertOk()->assertSee('$ 1.350');
    }

    public function test_producir_descuenta_materiales_suma_manillas_y_guarda_costos(): void
    {
        $hilo = Material::factory()->create(['nombre' => 'Hilo lila']);
        $broche = Material::factory()->create(['nombre' => 'Broche', 'unidad_base' => 'unidad', 'unidad_compra' => 'unidad']);
        $this->comprar($hilo, '20', '500');
        $this->comprar($broche, '10', '300', 'unidad');
        // El mismo hilo aparece dos veces: 180 + 90 = 270 cm por manilla.
        $diseno = $this->disenar([
            ['material_id' => $hilo->id, 'cantidad' => 2, 'medida' => '90'],
            ['material_id' => $hilo->id, 'cantidad' => 1, 'medida' => '90'],
            ['material_id' => $broche->id, 'cantidad' => 1, 'medida' => null],
        ]);

        $this->get(route('producciones.calculo', ['diseno_id' => $diseno->id, 'cantidad' => 5]))->assertOk()->assertSee('Hay material suficiente')->assertSee('1.350 cm');
        $this->post(route('producciones.store'), ['diseno_id' => $diseno->id, 'cantidad' => 5, 'costo_adicional' => '1000'])->assertSessionHasNoErrors();

        $produccion = Produccion::sole();
        $producto = ProductoTerminado::sole();
        $this->assertSame(['650.00', '5.00'], [$hilo->refresh()->existencia, $broche->refresh()->existencia]);
        // 1350 x 5 + 5 x 300 = 8250; más 1000 = 9250; entre 5 = 1850.
        $this->assertSame(['8250.00', '1850.000000'], [$produccion->costo_materiales, $produccion->costo_unitario]);
        $this->assertSame([5, '1850.000000', '12000.00'], [$producto->existencia, $producto->costo_promedio, $producto->precio_venta]);
        $this->get(route('producciones.show', $produccion))->assertOk()->assertSee('1.350 cm');
        $this->get(route('productos.show', $producto))->assertOk()->assertSee('PRD-0001');

        $this->post(route('producciones.anular', $produccion))->assertSessionHas('exito');
        $this->assertSame(['2000.00', 0], [$hilo->refresh()->existencia, $producto->refresh()->existencia]);
        $this->assertSame(EstadoOperacion::Anulada, $produccion->refresh()->estado);
        $this->delete(route('disenos.destroy', $diseno))->assertSessionHas('error');
    }

    public function test_sin_material_suficiente_no_se_guarda_nada_y_se_dice_cuanto_falta(): void
    {
        $hilo = Material::factory()->create(['nombre' => 'Hilo lila']);
        $this->comprar($hilo, '5.57', '500');
        $diseno = $this->disenar([['material_id' => $hilo->id, 'cantidad' => 3, 'medida' => '90']]);

        $this->get(route('producciones.calculo', ['diseno_id' => $diseno->id, 'cantidad' => 3]))->assertSee('Faltan 253 cm');
        $this->post(route('producciones.store'), ['diseno_id' => $diseno->id, 'cantidad' => 3])
            ->assertSessionHasErrors(['cantidad' => 'No alcanza el material. Faltan 253 cm (2,53 m) de Hilo lila.']);

        $this->assertSame(0, Produccion::count());
        $this->assertSame('557.00', $hilo->refresh()->existencia);
    }

    public function test_se_pueden_ingresar_manillas_hechas_antes_de_usar_el_sistema(): void
    {
        $hilo = Material::factory()->create();
        $diseno = $this->disenar([['material_id' => $hilo->id, 'cantidad' => 3, 'medida' => '90']]);
        $producto = $diseno->productoTerminado;

        $this->post(route('productos.ajustes.store', $producto), ['sentido' => 'entrada', 'cantidad' => 4, 'motivo' => 'Ya las tenía'])->assertSessionHasNoErrors();
        $this->post(route('productos.ajustes.store', $producto), ['sentido' => 'salida', 'cantidad' => 5, 'motivo' => 'Daño'])->assertSessionHasErrors('cantidad');

        $this->assertSame([4, '1350.000000'], [$producto->refresh()->existencia, $producto->costo_promedio]);
    }

    public function test_los_costos_solo_se_muestran_con_permiso(): void
    {
        $diseno = $this->disenar([['material_id' => Material::factory()->create()->id, 'cantidad' => 1, 'medida' => '90']]);
        $persona = User::factory()->create();
        $this->actingAs($persona)->get(route('disenos.show', $diseno))->assertForbidden();

        $persona->permisos()->create(['clave' => 'disenos', 'descripcion' => 'Diseños']);

        $this->actingAs($persona->fresh())->get(route('disenos.show', $diseno))->assertOk()->assertDontSee('Costo estimado');
        $this->get(route('compras.index'))->assertForbidden();
    }
}
