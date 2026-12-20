<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_un_visitante_ve_la_portada_y_el_panel_le_pide_ingresar(): void
    {
        $this->get('/')->assertOk()->assertSee('Entrar');
        $this->get(route('inicio'))->assertRedirect(route('login'));
        $this->get('/login')->assertOk();
    }
}
