<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
        $response->assertSessionHas(
            'status',
            'Si existe una cuenta con ese correo, enviaremos un enlace para restablecer la contraseña.'
        );
    }

    public function test_password_reset_response_does_not_reveal_unknown_emails(): void
    {
        Notification::fake();

        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'no-existe@example.com',
        ]);

        $response
            ->assertRedirect('/forgot-password')
            ->assertSessionHas(
                'status',
                'Si existe una cuenta con ese correo, enviaremos un enlace para restablecer la contraseña.'
            )
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_forgot_password_screen_has_spanish_recovery_guidance(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('¿Olvidaste tu contraseña?')
            ->assertSee('Enviar enlace de recuperación');
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response
                ->assertOk()
                ->assertSee('Crea una nueva contraseña')
                ->assertSee('Confirma la nueva contraseña');

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
