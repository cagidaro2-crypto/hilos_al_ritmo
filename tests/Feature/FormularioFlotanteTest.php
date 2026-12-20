<?php

namespace Tests\Feature;

use App\Http\Middleware\RespuestaFlotante;
use App\Models\Cliente;
use App\Models\Diseno;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormularioFlotanteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->administrador()->create())->withHeader(RespuestaFlotante::CABECERA, '1');
    }

    public function test_el_formulario_llega_sin_el_menu_de_la_pagina(): void
    {
        foreach (['materiales', 'categorias', 'colores', 'tipos-accesorio', 'proveedores', 'clientes', 'usuarios'] as $ruta) {
            $this->get(route("{$ruta}.create"))->assertOk()
                ->assertSee('<form', false)->assertSee('data-cancelar', false)->assertDontSee('<html', false);
        }
    }

    public function test_el_detalle_llega_sin_el_menu_y_con_sus_acciones(): void
    {
        $detalles = [
            [route('materiales.show', Material::factory()->create()), 'Ajustar existencia'],
            [route('clientes.show', Cliente::factory()->create()), 'Historial de compras'],
            [route('disenos.show', Diseno::factory()->create()), 'Usar como plantilla'],
        ];

        foreach ($detalles as [$direccion, $texto]) {
            $this->get($direccion)->assertOk()->assertSee($texto)->assertSee('<h1', false)->assertDontSee('<html', false);
        }
    }

    public function test_guardar_devuelve_el_destino_y_conserva_el_aviso(): void
    {
        $this->postJson(route('clientes.store'), ['nombre' => 'Laura Gómez'])
            ->assertOk()->assertExactJson(['destino' => route('clientes.index')])->assertSessionHas('exito');

        $this->assertSame('Laura Gómez', Cliente::sole()->nombre);
    }

    public function test_los_errores_llegan_por_campo(): void
    {
        $this->postJson(route('clientes.store'), ['correo' => 'mal'])->assertUnprocessable()->assertJsonValidationErrors(['nombre', 'correo']);
    }

    public function test_un_ajuste_sin_existencia_muestra_el_motivo_en_la_ventana(): void
    {
        $this->postJson(route('materiales.ajustes.store', Material::factory()->create()), [
            'sentido' => 'salida', 'cantidad' => '5', 'unidad' => 'cm', 'motivo' => 'Conteo',
        ])->assertUnprocessable()->assertJsonValidationErrors('cantidad');
    }

    public function test_editar_un_material_no_cambia_su_codigo(): void
    {
        $material = Material::factory()->create(['codigo' => '004']);

        $this->putJson(route('materiales.update', $material), [
            'codigo' => 'OTRO', 'nombre' => 'Hilo nuevo', 'categoria_id' => $material->categoria_id, 'unidad_base' => 'cm',
            'stock_minimo' => '0', 'precio_compra' => '500', 'unidad_compra' => 'm',
        ])->assertOk();

        $this->assertSame(['004', 'Hilo nuevo'], [$material->refresh()->codigo, $material->nombre]);
    }
}
