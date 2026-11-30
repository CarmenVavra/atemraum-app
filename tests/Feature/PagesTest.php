<?php

namespace Tests\Feature;

use App\Actions\SetUpNewUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public static function protectedPages(): array
    {
        return [['/heute'], ['/radar'], ['/vital'], ['/ziele'], ['/konto']];
    }

    /** @dataProvider protectedPages */
    public function test_app_areas_require_login(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    /** @dataProvider protectedPages */
    public function test_app_areas_render_for_new_user(string $url): void
    {
        $user = User::factory()->create();
        (new SetUpNewUser)->handle($user);

        $this->actingAs($user)->get($url)->assertOk()->assertSee('Atemraum');
    }

    public function test_root_redirects_to_today(): void
    {
        $this->get('/')->assertRedirect('/heute');
    }

    public function test_today_page_shows_core_sections(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/heute')
            ->assertOk()
            ->assertSee('Tages-Korridor')
            ->assertSee('Aufschieben (5 / 10 Min.)')
            ->assertSee('Atem-Reset')
            ->assertSee('Zigarette eintragen')
            ->assertSee('Mini-Check-in heute')
            ->assertSee('Wunsch-Topf');
    }

    public function test_seeded_demo_data_renders_on_all_pages(): void
    {
        $this->seed();
        $user = User::where('email', 'demo@atemraum.test')->firstOrFail();

        foreach (['/heute', '/radar', '/vital', '/ziele'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
        $this->actingAs($user)->get('/radar')->assertSee('Wann das Verlangen kommt')->assertSee('Stress');
        $this->actingAs($user)->get('/ziele')->assertSee('Wellness-Auszeit');
    }

    public function test_pages_never_use_native_browser_dialogs(): void
    {
        $user = User::factory()->create();

        foreach (['/heute', '/radar', '/vital', '/ziele', '/konto'] as $url) {
            $html = $this->actingAs($user)->get($url)->getContent();
            $this->assertDoesNotMatchRegularExpression('/\b(alert|confirm|prompt)\(/', $html, $url);
        }
    }

    public function test_legal_pages_are_public_and_use_legal_config(): void
    {
        config(['legal.owner_name' => 'Musterfrau GmbH', 'legal.vat_id' => 'DE123456789']);

        $this->get('/impressum')->assertOk()->assertSee('Impressum')->assertSee('Musterfrau GmbH')->assertSee('DE123456789');
        $this->get('/datenschutz')->assertOk()->assertSee('Datenschutzerklärung')->assertSee('Musterfrau GmbH');
    }

    public function test_layout_links_legal_pages_and_pwa_manifest(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/heute')
            ->assertSee(route('legal.imprint'))
            ->assertSee(route('legal.privacy'))
            ->assertSee('/manifest.json')
            ->assertSee('/app-icons/apple-touch-icon.png')
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('fonts.gstatic.com');
    }
}
