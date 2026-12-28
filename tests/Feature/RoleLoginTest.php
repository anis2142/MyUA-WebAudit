<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleLoginTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $role = 'auditor'): User
    {
        $user = User::factory()->create(['password' => 'correct-password']);
        $user->role = $role;
        $user->save();

        return $user;
    }

    private function localApp(): void
    {
        $this->app->instance('env', 'local');
        config(['app.env' => 'local']);
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1']);
    }

    public function test_login_page_offers_both_roles(): void
    {
        $this->get('/login')->assertOk()
            ->assertSeeText('Login as')
            ->assertSeeText('Auditor')
            ->assertSeeText('Admin');
    }

    public function test_auditor_cannot_log_in_as_admin_by_selecting_that_role(): void
    {
        $user = $this->account();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'correct-password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame('auditor', $user->fresh()->role);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'correct-password',
            'role' => 'auditor',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticatedAs($user);
        $this->get('/users')->assertForbidden();
    }

    public function test_admin_can_select_admin_and_access_user_management(): void
    {
        $admin = $this->account('admin');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'correct-password',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/users')->assertOk();
    }

    public function test_public_registration_cannot_create_an_admin(): void
    {
        $this->post('/register', [
            'name' => 'New Auditor',
            'email' => 'new-auditor@example.test',
            'password' => 'correct-password',
            'password_confirmation' => 'correct-password',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'new-auditor@example.test',
            'role' => 'auditor',
        ]);
    }

    public function test_local_setup_requires_correct_password_and_only_first_admin_can_be_created(): void
    {
        $this->localApp();
        $first = $this->account();
        $second = $this->account();

        $this->actingAs($first)
            ->get('http://127.0.0.1/admin-setup')
            ->assertOk()->assertSee('Set up administrator');

        $this->post('http://127.0.0.1/admin-setup', ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');
        $this->assertSame('auditor', $first->fresh()->role);

        $this->post('http://127.0.0.1/admin-setup', ['password' => 'correct-password'])->assertRedirect();
        $this->assertSame('admin', $first->fresh()->role);
        $this->assertDatabaseCount('users', 2);

        $this->actingAs($second)->get('http://127.0.0.1/admin-setup')->assertForbidden();
        $this->post('http://127.0.0.1/admin-setup', ['password' => 'correct-password'])->assertForbidden();
        $this->assertSame('auditor', $second->fresh()->role);
        $this->assertSame(1, User::where('role', 'admin')->count());
    }

    public function test_setup_is_disabled_outside_local_environment(): void
    {
        $user = $this->account();
        $this->actingAs($user)->get('http://127.0.0.1/admin-setup')->assertForbidden();
        $this->post('http://127.0.0.1/admin-setup', ['password' => 'correct-password'])->assertForbidden();
        $this->assertSame('auditor', $user->fresh()->role);
    }

    public function test_local_setup_denies_remote_and_proxied_requests(): void
    {
        $this->localApp();
        $user = $this->account();
        $this->actingAs($user)->withServerVariables(['REMOTE_ADDR' => '198.51.100.2'])
            ->post('http://127.0.0.1/admin-setup', ['password' => 'correct-password'])->assertForbidden();

        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withHeader('X-Forwarded-For', '198.51.100.2')
            ->post('http://127.0.0.1/admin-setup', ['password' => 'correct-password'])->assertForbidden();

        $this->assertSame('auditor', $user->fresh()->role);
    }

    public function test_guests_cannot_set_up_admin_without_logging_in(): void
    {
        $this->localApp();
        $this->get('http://127.0.0.1/admin-setup')->assertRedirect();
        $this->assertGuest();
    }
}
