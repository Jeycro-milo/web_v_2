<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JuegosTest extends TestCase
{
    use RefreshDatabase;

    public function test_games_are_not_published_in_public_routes(): void
    {
        $this->get('/juegos')->assertNotFound();
        $this->get('/juegos/crucigrama')->assertNotFound();
    }

    public function test_game_file_is_retained_for_future_activation(): void
    {
        $game = file_get_contents(base_path('resources/games/crucigrama.html'));

        $this->assertStringContainsString('Crucigrama del Resguardo Indígena de Yascual', $game);
        $this->assertStringContainsString('Volver a todos los juegos', $game);
        $this->assertStringContainsString('Muy difícil', $game);
    }
}
