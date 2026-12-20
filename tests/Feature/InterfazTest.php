<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterfazTest extends TestCase
{
    use RefreshDatabase;

    public function test_inicio_muestra_el_menu_y_marca_la_pagina_activa(): void
    {
        $this->actingAs(User::factory()->administrador()->create())->get(route('inicio'))
            ->assertOk()
            ->assertSee('Productos terminados')
            ->assertSee('aria-current="page"', false);
    }

    public function test_la_pagina_de_componentes_se_muestra(): void
    {
        $this->actingAs(User::factory()->administrador()->create())->get(route('componentes'))
            ->assertOk()
            ->assertSee('Componentes de la interfaz');
    }

    public function test_el_boton_de_tema_esta_en_el_ingreso_y_en_las_paginas(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('data-cambiar-tema', false);

        $this->actingAs(User::factory()->administrador()->create())->get(route('inicio'))
            ->assertSee('data-cambiar-tema', false)
            ->assertSee('Cambiar al tema Amanecer');
    }
}
