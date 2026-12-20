<?php

namespace Tests\Feature;

use App\Enums\EstadoInventario;
use App\Enums\TipoMovimiento;
use App\Exceptions\ExistenciaInsuficiente;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Color;
use App\Models\Material;
use App\Models\Proveedor;
use App\Models\User;
use App\Services\InventarioService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->administrador()->create();
        $this->actingAs($this->admin);
    }

    /**
     * @param  array<string, mixed>  $cambios
     * @return array<string, mixed>
     */
    private function datos(array $cambios = []): array
    {
        return [
            'nombre' => 'Hilo chino lila', 'categoria_id' => Categoria::factory()->create()->id,
            'unidad_base' => 'cm', 'stock_minimo' => '100', 'precio_compra' => '500', 'unidad_compra' => 'm', ...$cambios,
        ];
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function conversiones(): array
    {
        return [
            'centímetros' => ['557', 'cm', '557.00'],
            'metros' => ['5.57', 'm', '557.00'],
            'rollos' => ['1.5', 'rollo', '7500.00'],
        ];
    }

    #[DataProvider('conversiones')]
    public function test_la_existencia_inicial_se_convierte_a_centimetros(string $cantidad, string $unidad, string $esperado): void
    {
        $this->post(route('materiales.store'), $this->datos(['cm_por_rollo' => '5000', 'existencia_inicial' => $cantidad, 'unidad_inicial' => $unidad]))
            ->assertSessionHasNoErrors();

        $material = Material::sole();
        $this->assertSame(sprintf('MAT-%04d', $material->id), $material->codigo);
        $this->assertSame($esperado, $material->existencia);
        $this->assertSame('5.000000', $material->costo_promedio);
        $this->assertSame(TipoMovimiento::Inicial, $material->movimientos()->sole()->tipo);
    }

    public function test_rechaza_unidades_incompatibles_y_rollos_sin_medida(): void
    {
        $this->post(route('materiales.store'), $this->datos(['unidad_base' => 'unidad']))->assertSessionHasErrors('unidad_compra');
        $this->post(route('materiales.store'), $this->datos(['unidad_compra' => 'rollo']))->assertSessionHasErrors('cm_por_rollo');
        $this->assertDatabaseEmpty('materiales');
    }

    public function test_una_salida_descuenta_y_guarda_el_historial(): void
    {
        $material = Material::factory()->create(['existencia' => 557]);

        $this->post(route('materiales.ajustes.store', $material), ['sentido' => 'salida', 'cantidad' => '2.7', 'unidad' => 'm', 'motivo' => 'Conteo'])
            ->assertSessionHasNoErrors();

        $this->assertSame('287.00', $material->refresh()->existencia);
        $movimiento = $material->movimientos()->sole();
        $this->assertSame(['557.00', '-270.00', '287.00'], [$movimiento->saldo_anterior, $movimiento->cantidad, $movimiento->saldo_nuevo]);
        $this->assertTrue($movimiento->usuario->is($this->admin));
    }

    public function test_no_permite_sacar_mas_de_lo_que_hay_e_informa_cuanto_falta(): void
    {
        $material = Material::factory()->create(['existencia' => 100]);

        $this->post(route('materiales.ajustes.store', $material), ['sentido' => 'salida', 'cantidad' => '143', 'unidad' => 'cm', 'motivo' => 'Error'])
            ->assertSessionHasErrors(['cantidad' => "Faltan 43 cm de {$material->nombre}."]);

        $this->assertSame('100.00', $material->refresh()->existencia);
        $this->assertDatabaseEmpty('movimientos_inventario');
    }

    public function test_una_entrada_recalcula_el_costo_promedio_y_una_salida_no(): void
    {
        $material = Material::factory()->create(['existencia' => 100, 'costo_promedio' => 5]);
        $inventario = app(InventarioService::class);

        $inventario->mover($material, TipoMovimiento::Compra, '300', $this->admin, '9');
        $this->assertSame('8.000000', $material->refresh()->costo_promedio);

        $inventario->mover($material, TipoMovimiento::Produccion, '-50', $this->admin);
        $this->assertSame('8.000000', $material->refresh()->costo_promedio);

        $this->expectException(ExistenciaInsuficiente::class);
        $inventario->mover($material, TipoMovimiento::Produccion, '-351', $this->admin);
    }

    public function test_filtra_por_texto_color_y_estado(): void
    {
        $lila = Material::factory()->create(['nombre' => 'Hilo lila', 'existencia' => 500]);
        Material::factory()->create(['nombre' => 'Hilo negro', 'existencia' => 0]);
        Material::factory()->create(['nombre' => 'Hilo rojo', 'existencia' => 50]);

        $nombres = fn (array $filtros) => $this->get(route('materiales.index', $filtros))->assertOk()->viewData('materiales')->pluck('nombre')->all();

        $this->assertSame(['Hilo lila'], $nombres(['buscar' => 'lila']));
        $this->assertSame(['Hilo lila'], $nombres(['color' => $lila->color_id]));
        $this->assertSame(['Hilo negro'], $nombres(['estado' => EstadoInventario::Agotado->value]));
        $this->assertSame(['Hilo rojo'], $nombres(['estado' => EstadoInventario::Bajo->value]));
    }

    public function test_el_material_nuevo_aparece_primero_en_la_lista(): void
    {
        Material::factory()->create(['nombre' => 'Anterior']);

        $this->post(route('materiales.store'), $this->datos())->assertRedirect(route('materiales.index'));

        $this->get(route('materiales.index'))->assertSeeInOrder(['Hilo chino lila', 'Anterior']);
    }

    public function test_reemplazar_la_foto_borra_la_anterior(): void
    {
        Storage::fake('public');
        $this->post(route('materiales.store'), $this->datos(['foto' => UploadedFile::fake()->image('uno.jpg')]))->assertSessionHasNoErrors();
        $material = Material::sole();
        $primera = $material->foto;
        Storage::disk('public')->assertExists($primera);

        $this->put(route('materiales.update', $material), $this->datos(['foto' => UploadedFile::fake()->image('dos.png')]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($primera)->assertExists($material->refresh()->foto);

        $this->put(route('materiales.update', $material), $this->datos(['foto' => UploadedFile::fake()->create('virus.php', 5)]))->assertSessionHasErrors('foto');
    }

    public function test_solo_se_elimina_lo_que_no_tiene_historial(): void
    {
        $usado = Material::factory()->create(['existencia' => 10]);
        app(InventarioService::class)->mover($usado, TipoMovimiento::Ajuste, '-1', $this->admin);
        $libre = Material::factory()->create();

        $this->delete(route('materiales.destroy', $usado))->assertSessionHas('error');
        $this->delete(route('materiales.destroy', $libre))->assertSessionHas('exito');
        $this->delete(route('colores.destroy', $usado->color))->assertSessionHas('error');

        $this->assertModelExists($usado);
        $this->assertModelMissing($libre);
        $this->assertModelExists($usado->color);
    }

    public function test_los_catalogos_se_crean_se_editan_y_se_eliminan(): void
    {
        foreach ([
            'categorias' => [Categoria::class, ['nombre' => 'Semillas', 'clasificacion' => 'otro']],
            'colores' => [Color::class, ['nombre' => 'Turquesa', 'codigo_hex' => '#40E0D0']],
            'proveedores' => [Proveedor::class, ['nombre' => 'Hilos del Centro', 'correo' => 'ventas@example.com']],
            'clientes' => [Cliente::class, ['nombre' => 'Laura Gómez', 'telefono' => '3001234567']],
        ] as $ruta => [$modelo, $datos]) {
            $this->get(route("{$ruta}.create"))->assertOk();
            $this->post(route("{$ruta}.store"), $datos)->assertRedirect(route("{$ruta}.index"))->assertSessionHasNoErrors();
            $registro = $modelo::firstWhere('nombre', $datos['nombre']);
            $this->get(route("{$ruta}.index"))->assertOk()->assertSee($datos['nombre']);
            $this->get(route("{$ruta}.edit", $registro))->assertOk();
            $this->put(route("{$ruta}.update", $registro), [...$datos, 'nombre' => 'Cambiado'])->assertSessionHasNoErrors();
            $this->assertSame('Cambiado', $registro->refresh()->nombre);
            $this->delete(route("{$ruta}.destroy", $registro))->assertSessionHas('exito');
            $this->assertModelMissing($registro);
        }
    }

    public function test_sin_permiso_no_se_entra_a_los_modulos(): void
    {
        $this->actingAs(User::factory()->create());
        $material = Material::factory()->create();

        foreach (['materiales', 'categorias', 'colores', 'tipos-accesorio', 'proveedores', 'clientes'] as $ruta) {
            $this->get(route("{$ruta}.index"))->assertForbidden();
        }
        $this->post(route('materiales.ajustes.store', $material), [])->assertForbidden();
    }
}
