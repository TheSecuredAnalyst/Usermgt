<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'password']);

        $response = $this->post('/login', ['email' => $admin->email, 'password' => 'password']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_officer_is_redirected_to_officer_dashboard(): void
    {
        $officer = User::factory()->officer()->create(['password' => 'password']);

        $response = $this->post('/login', ['email' => $officer->email, 'password' => 'password']);

        $response->assertRedirect(route('officer.dashboard'));
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_officer_cannot_log_in(): void
    {
        $officer = User::factory()->officer()->create(['password' => 'password', 'is_active' => false]);

        $response = $this->post('/login', ['email' => $officer->email, 'password' => 'password']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
