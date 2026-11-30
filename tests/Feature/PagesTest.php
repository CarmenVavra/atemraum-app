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

    public function test_log_cigarette_button_comes_first_on_today_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/heute')
            ->assertSeeInOrder(['Zigarette eintragen', 'Tages-Korridor', 'Aufschieben (5 / 10 Min.)']);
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
        config(['legal.name' => 'Erika Musterfrau', 'legal.address' => 'c/o Impressum-Service 1', 'legal.zip_city' => '1010 Wien']);

        $this->get('/impressum')->assertOk()->assertSee('Impressum')->assertSee('Erika Musterfrau')->assertSee('c/o Impressum-Service 1')->assertSee('1010 Wien');
        $this->get('/datenschutz')->assertOk()->assertSee('Datenschutzerklärung')->assertSee('Erika Musterfrau');

        // Ohne LEGAL_ADDRESS erscheinen nur PLZ/Ort – keine leere Zeile, kein Platzhalter
        config(['legal.address' => null]);
        $this->get('/impressum')->assertOk()->assertDontSee('c/o Impressum-Service 1');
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
