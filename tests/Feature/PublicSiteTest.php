<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Livewire\MemberRegistrationForm;
use App\Models\ContactMessage;
use App\Models\MemberRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['home', 'about', 'programs', 'structure', 'news', 'documents', 'join', 'contact'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_security_headers_are_present(): void
    {
        $this->get(route('home'))
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_member_registration_is_stored(): void
    {
        Livewire::test(MemberRegistrationForm::class)
            ->set('full_name', 'Budi Santoso')
            ->set('email', 'budi@example.com')
            ->set('phone', '081234567890')
            ->set('province', 'Jawa Tengah')
            ->set('regency', 'Surakarta')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseHas('member_registrations', ['email' => 'budi@example.com', 'status' => 'pending']);
    }

    public function test_registration_requires_consent(): void
    {
        Livewire::test(MemberRegistrationForm::class)
            ->set('full_name', 'Budi Santoso')
            ->set('email', 'budi@example.com')
            ->set('phone', '081234567890')
            ->set('province', 'Jawa Tengah')
            ->set('regency', 'Surakarta')
            ->call('submit')
            ->assertHasErrors('consent');

        $this->assertSame(0, MemberRegistration::count());
    }

    public function test_honeypot_blocks_bots_silently(): void
    {
        Livewire::test(ContactForm::class)
            ->set('website', 'http://spam.example')
            ->set('name', 'Bot')
            ->set('email', 'bot@example.com')
            ->set('subject', 'Spam')
            ->set('message', 'Pesan spam panjang sekali')
            ->call('submit');

        $this->assertSame(0, ContactMessage::count());
    }
}
