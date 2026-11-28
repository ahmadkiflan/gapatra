<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\SocialLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BannerSocialTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_banner_is_used_for_that_page(): void
    {
        Banner::create(['page' => 'about', 'image' => 'banners/tentang.jpg', 'is_active' => true]);

        $this->get(route('about'))->assertOk()->assertSee('storage/banners/tentang.jpg', false);
        $this->get(route('programs'))->assertOk()->assertDontSee('banners/tentang.jpg', false);
    }

    public function test_all_pages_banner_is_the_fallback(): void
    {
        Banner::create(['page' => 'all', 'image' => 'banners/umum.jpg', 'is_active' => true]);

        $this->get(route('programs'))->assertOk()->assertSee('storage/banners/umum.jpg', false);
    }

    public function test_inactive_banner_is_not_shown(): void
    {
        Banner::create(['page' => 'contact', 'image' => 'banners/nonaktif.jpg', 'is_active' => false]);

        $this->get(route('contact'))->assertOk()->assertDontSee('banners/nonaktif.jpg', false);
    }

    public function test_home_can_have_several_banners(): void
    {
        Banner::create(['page' => 'home', 'image' => 'banners/a.jpg', 'sort_order' => 1]);
        Banner::create(['page' => 'home', 'image' => 'banners/b.jpg', 'sort_order' => 2]);

        $this->get(route('home'))->assertOk()
            ->assertSee('banners/a.jpg', false)
            ->assertSee('banners/b.jpg', false);
    }

    public function test_social_links_show_in_footer_and_contact(): void
    {
        SocialLink::create(['platform' => 'instagram', 'label' => '@gapatra.id', 'url' => 'https://instagram.com/gapatra.id']);

        $this->get(route('contact'))->assertOk()
            ->assertSee('https://instagram.com/gapatra.id', false)
            ->assertSee('@gapatra.id');
    }

    public function test_unsafe_or_inactive_social_links_are_hidden(): void
    {
        SocialLink::create(['platform' => 'website', 'url' => 'javascript:alert(1)']);
        SocialLink::create(['platform' => 'facebook', 'url' => 'https://facebook.com/tersembunyi', 'is_active' => false]);

        $this->get(route('home'))->assertOk()
            ->assertDontSee('javascript:alert(1)', false)
            ->assertDontSee('facebook.com/tersembunyi', false);
    }

    public function test_whatsapp_button_uses_social_link_when_available(): void
    {
        SocialLink::create(['platform' => 'whatsapp', 'url' => 'https://wa.me/6281234567890']);

        $this->get(route('home'))->assertOk()->assertSee('https://wa.me/6281234567890', false);
    }
}
