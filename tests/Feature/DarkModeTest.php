<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DarkModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_script_and_toggle_are_rendered_on_every_public_page(): void
    {
        foreach (['home', 'about', 'programs', 'structure', 'news', 'documents', 'join', 'contact'] as $route) {
            $this->get(route($route))->assertOk()
                ->assertSee("localStorage.getItem('theme')", false)
                ->assertSee('toggleTheme()', false)
                ->assertSee('prefers-color-scheme: dark', false);
        }
    }
}
