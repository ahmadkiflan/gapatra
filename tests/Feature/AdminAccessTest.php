<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return tap(User::factory()->create(), fn ($u) => $u->forceFill(['is_admin' => true])->save());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/'.config('gapatra.admin_path'))->assertRedirect();
    }

    public function test_only_admins_can_access_the_panel(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertTrue($this->admin()->canAccessPanel($panel));
        $this->assertFalse(User::factory()->create()->canAccessPanel($panel));
    }

    public function test_regular_user_is_forbidden_from_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/'.config('gapatra.admin_path'))
            ->assertForbidden();
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'X', 'email' => 'x@example.com', 'password' => 'secret-123', 'is_admin' => true]);

        $this->assertFalse((bool) $user->fresh()->is_admin);
    }

    public function test_make_admin_command_toggles_access(): void
    {
        $user = User::factory()->create();

        $this->artisan('gapatra:admin', ['email' => $user->email])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);

        $this->artisan('gapatra:admin', ['email' => $user->email, '--revoke' => true])->assertSuccessful();
        $this->assertFalse($user->fresh()->is_admin);
    }
}
