<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Admin-only route registered for this test class only, so no
     * testing endpoint is left in routes/web.php.
     */
    private const ADMIN_URI = '/_test/admin-only';

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:admin'])
            ->get(self::ADMIN_URI, fn () => 'Admin Area');
    }

    public function test_guests_are_redirected_to_login_from_admin_routes(): void
    {
        $response = $this->get(self::ADMIN_URI);

        $this->assertGuest();
        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_admin_can_access_admin_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(self::ADMIN_URI);

        $response->assertOk();
        $response->assertSee('Admin Area');
    }

    public function test_petugas_is_forbidden_from_admin_routes(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->get(self::ADMIN_URI);

        $response->assertForbidden();
    }

    public function test_petugas_cannot_gain_admin_access_through_request_input(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->get(self::ADMIN_URI.'?role=admin')
            ->assertForbidden();

        $this->actingAs($petugas)
            ->withHeader('X-Role', 'admin')
            ->get(self::ADMIN_URI)
            ->assertForbidden();

        $this->assertSame('petugas', $petugas->fresh()->role);
    }

    public function test_guests_are_redirected_to_login_from_dashboard(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('login', absolute: false));

        $this->get('/petugas/dashboard')
            ->assertRedirect(route('login', absolute: false));

        $this->assertGuest();
    }

    public function test_admin_and_petugas_can_access_their_own_prefixed_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/profile')->assertOk();
        $this->actingAs($admin)->get('/admin/books')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $this->actingAs($petugas)->get('/petugas/dashboard')->assertOk();
        $this->actingAs($petugas)->get('/petugas/profile')->assertOk();
        $this->actingAs($petugas)->get('/petugas/books')->assertOk();
    }

    public function test_users_cannot_access_other_role_prefix_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($admin)->get('/petugas/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/petugas/profile')->assertForbidden();
        $this->actingAs($admin)->get('/petugas/books')->assertForbidden();

        $this->actingAs($petugas)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($petugas)->get('/admin/profile')->assertForbidden();
        $this->actingAs($petugas)->get('/admin/books')->assertForbidden();
        $this->actingAs($petugas)->get('/admin/users')->assertForbidden();
        $this->actingAs($petugas)->get('/petugas/users')->assertNotFound();
    }

    public function test_invalid_prefix_and_old_unprefixed_routes_return_404(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['/superadmin/books', '/dashboard', '/books', '/profile', '/users'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertNotFound();
        }
    }

    public function test_cross_role_intended_url_does_not_redirect_after_login(): void
    {
        $petugas = User::factory()->petugas()->create();

        // Guest mencoba membuka halaman admin lalu login sebagai petugas.
        $this->get('/admin/books')->assertRedirect(route('login', absolute: false));

        $this->post('/login', [
            'email' => $petugas->email,
            'password' => 'password',
        ])->assertRedirect('/petugas/dashboard');
    }
}
