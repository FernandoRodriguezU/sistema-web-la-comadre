<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /** La raiz lleva al inicio de sesion si no se ha ingresado. */
    public function test_la_raiz_lleva_al_login(): void
    {
        $this->get('/')->assertRedirect('/inicio');
        $this->get('/inicio')->assertRedirect('/login');
    }
}
