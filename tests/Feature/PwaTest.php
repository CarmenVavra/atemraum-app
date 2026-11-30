<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_manifest_is_valid_and_points_to_app_icons(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.json')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Atemraum', $manifest['name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertNotEmpty($manifest['icons']);

        foreach ($manifest['icons'] as $icon) {
            $this->assertStringStartsWith('/app-icons/', $icon['src']);
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }
    }

    public function test_no_forbidden_icon_directories_exist(): void
    {
        $this->assertDirectoryDoesNotExist(public_path('icon'));
        $this->assertDirectoryDoesNotExist(public_path('icons'));
        $this->assertDirectoryExists(public_path('app-icons'));
    }

    public function test_service_worker_and_local_fonts_exist(): void
    {
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('fonts/atkinson-hyperlegible-next-latin-wght-normal.woff2'));
    }

    public function test_offline_page_is_available(): void
    {
        $this->get('/offline')->assertOk()->assertSee('Gerade offline');
    }
}
