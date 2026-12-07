<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JuegosTest extends TestCase
{
    use RefreshDatabase;

    public function test_games_page_lists_the_available_and_upcoming_games(): void
    {
        $response = $this->get(route('public.juegos'));

        $response->assertOk()
            ->assertSee('Crucigrama cultural')
            ->assertSee('Memoria ancestral')
            ->assertSee('Trivia cultural')
            ->assertSee('Sopa de letras')
            ->assertSee(route('public.juegos.crucigrama'));
    }

    public function test_home_and_history_link_to_the_games_catalog(): void
    {
        $this->get(route('public.inicio'))
            ->assertOk()
            ->assertSee(route('public.juegos'));

        $this->get(route('public.historia'))
            ->assertOk()
            ->assertSee(route('public.juegos'));
    }

    public function test_cultural_crossword_is_available(): void
    {
        $response = $this->get(route('public.juegos.crucigrama'));

        $response->assertOk();

        $game = file_get_contents(base_path('resources/games/crucigrama.html'));

        $this->assertStringContainsString('Crucigrama del Resguardo Indígena de Yascual', $game);
        $this->assertStringContainsString('Volver a todos los juegos', $game);
        $this->assertStringContainsString('Muy difícil', $game);
    }
}
