<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Color;
use App\Models\Diseno;
use App\Models\Material;
use App\Models\Permiso;
use App\Models\ProductoTerminado;
use App\Models\Rol;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BaseDeDatosTest extends TestCase
{
    use RefreshDatabase;

    public function test_los_datos_iniciales_no_se_duplican_al_cargarlos_dos_veces(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, Rol::count());
        $this->assertSame(8, Categoria::count());
        $this->assertSame(0, User::count());
    }

    public function test_tres_hebras_de_90_cm_consumen_270_cm(): void
    {
        $diseno = Diseno::factory()->create();
        $hilo = Material::factory()->create();

        $linea = $diseno->materiales()->create(['material_id' => $hilo->id, 'orden' => 1, 'cantidad' => 3, 'medida' => 90]);

        $this->assertSame('270.00', $linea->refresh()->consumoPorManilla());
    }

    public function test_las_fotos_del_diseno_salen_en_orden_y_no_repiten_posicion(): void
    {
        $diseno = Diseno::factory()->create();
        foreach ([3, 1, 2] as $orden) {
            $diseno->fotos()->create(['ruta' => "foto-{$orden}.jpg", 'orden' => $orden]);
        }

        $this->assertSame(['foto-1.jpg', 'foto-2.jpg', 'foto-3.jpg'], $diseno->fotos->pluck('ruta')->all());

        $this->expectException(UniqueConstraintViolationException::class);
        $diseno->fotos()->create(['ruta' => 'otra.jpg', 'orden' => 1]);
    }

    public function test_no_se_puede_borrar_un_color_en_uso(): void
    {
        $material = Material::factory()->create();

        $this->expectException(QueryException::class);
        Color::findOrFail($material->color_id)->delete();
    }

    public function test_un_diseno_tiene_un_solo_producto_terminado(): void
    {
        $producto = ProductoTerminado::factory()->create();

        $this->assertTrue($producto->diseno->productoTerminado->is($producto));

        $this->expectException(UniqueConstraintViolationException::class);
        ProductoTerminado::factory()->create(['diseno_id' => $producto->diseno_id]);
    }

    public function test_los_permisos_se_asignan_a_cada_usuario(): void
    {
        $permiso = Permiso::create(['clave' => 'ventas', 'descripcion' => 'Registrar ventas']);
        $usuario = User::factory()->create();

        $usuario->permisos()->attach($permiso);

        $this->assertTrue($permiso->usuarios->first()->is($usuario));
    }
}
