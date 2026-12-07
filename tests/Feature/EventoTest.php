<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventoTest extends TestCase
{
    use RefreshDatabase; // 👈 ESTA LÍNEA ES LA CLAVE

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}