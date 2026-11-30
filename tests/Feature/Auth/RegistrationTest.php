<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('today', absolute: false));

        $user = auth()->user();
        $this->assertNotNull($user->settings()->first());
        $this->assertSame(3, $user->smokeFreeWindows()->count());
        $this->assertSame(4, $user->checkups()->count());
    }

    public function test_registration_shows_german_validation_messages(): void
    {
        $this->post('/register', ['name' => '', 'email' => 'kein-mail', 'password' => 'x', 'password_confirmation' => 'y'])
            ->assertSessionHasErrors(['name' => 'Bitte fülle Name aus.']);
    }

    public function test_auth_pages_are_german(): void
    {
        $this->get('/login')->assertSee('Passwort vergessen?')->assertSee('Anmelden');
        $this->get('/forgot-password')->assertSee('Link zum Zurücksetzen senden');
    }
}
