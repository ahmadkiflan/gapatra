<?php

namespace Tests\Feature;

use App\Models\Logo;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_logo_is_used_when_none_uploaded(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('images/logo.svg', false);
    }

    public function test_uploaded_main_logo_replaces_default_in_header_and_favicon(): void
    {
        Logo::create(['placement' => 'main', 'image' => 'logos/gapatra.png']);

        $this->get(route('home'))->assertOk()
            ->assertSee('storage/logos/gapatra.png', false)
            ->assertDontSee('images/logo.svg', false);
    }

    public function test_separate_favicon_is_used_for_the_tab_icon(): void
    {
        Logo::create(['placement' => 'main', 'image' => 'logos/utama.png']);
        Logo::create(['placement' => 'favicon', 'image' => 'logos/ikon.png']);

        $this->get(route('home'))->assertOk()
            ->assertSee('<link rel="icon" href="'.asset('storage/logos/ikon.png').'">', false);
    }

    public function test_inactive_logo_is_ignored(): void
    {
        Logo::create(['placement' => 'main', 'image' => 'logos/nonaktif.png', 'is_active' => false]);

        $this->get(route('home'))->assertOk()->assertDontSee('logos/nonaktif.png', false);
    }

    public function test_dropdown_menu_lists_programs_and_page_anchors(): void
    {
        Program::create(['name' => 'GAPATRA Berdaya', 'slug' => 'gapatra-berdaya', 'subtitle' => 'Pemberdayaan Petani', 'sort_order' => 1]);

        $this->get(route('contact'))->assertOk()
            ->assertSee(route('programs').'#gapatra-berdaya', false)
            ->assertSee(route('about').'#filosofi-logo', false)
            ->assertSee(route('structure').'#bidang', false);
    }

    public function test_anchor_targets_exist_on_destination_pages(): void
    {
        $this->get(route('about'))->assertOk()
            ->assertSee('id="profil"', false)
            ->assertSee('id="visi-misi"', false)
            ->assertSee('id="filosofi-logo"', false)
            ->assertSee('id="kegiatan"', false);

        $this->get(route('structure'))->assertOk()
            ->assertSee('id="tingkatan"', false)
            ->assertSee('id="bidang"', false)
            ->assertSee('id="pengurus"', false);
    }
}
