<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.utama@smpd.test',
        ]);

        $this->petugas = User::factory()->petugas()->create([
            'name' => 'Petugas Satu',
            'email' => 'petugas.satu@smpd.test',
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $user = $this->petugas;

        $this->get(route('users.index'))->assertRedirect(route('login'));
        $this->get(route('users.create'))->assertRedirect(route('login'));
        $this->post(route('users.store'), [])->assertRedirect(route('login'));
        $this->get(route('users.edit', $user))->assertRedirect(route('login'));
        $this->put(route('users.update', $user), [])->assertRedirect(route('login'));
        $this->delete(route('users.destroy', $user))->assertRedirect(route('login'));
    }

    public function test_petugas_is_forbidden_from_user_management_routes(): void
    {
        $target = User::factory()->petugas()->create();

        $this->actingAs($this->petugas)->get(route('users.index'))->assertForbidden();
        $this->actingAs($this->petugas)->get(route('users.create'))->assertForbidden();
        $this->actingAs($this->petugas)->post(route('users.store'), [])->assertForbidden();
        $this->actingAs($this->petugas)->get(route('users.edit', $target))->assertForbidden();
        $this->actingAs($this->petugas)->put(route('users.update', $target), [])->assertForbidden();
        $this->actingAs($this->petugas)->delete(route('users.destroy', $target))->assertForbidden();
    }

    public function test_admin_can_view_users_index_and_filter_by_search_and_role(): void
    {
        $extraAdmin = User::factory()->admin()->create([
            'name' => 'Budi Admin',
            'email' => 'budi.admin@smpd.test',
        ]);

        $response = $this->actingAs($this->admin)->get(route('users.index'));

        $response->assertOk();
        $response->assertViewIs('users.index');
        $response->assertSee('Admin Utama');
        $response->assertSee('Petugas Satu');
        $response->assertSee('Budi Admin');

        // Search by name or email
        $this->actingAs($this->admin)
            ->get(route('users.index', ['search' => 'petugas.satu']))
            ->assertOk()
            ->assertSee('Petugas Satu')
            ->assertDontSee('Budi Admin');

        // Filter by role
        $this->actingAs($this->admin)
            ->get(route('users.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertSee($extraAdmin->name)
            ->assertDontSee('Petugas Satu');
    }

    public function test_admin_can_view_create_page_and_store_new_user(): void
    {
        $this->actingAs($this->admin)
            ->get(route('users.create'))
            ->assertOk()
            ->assertViewIs('users.create')
            ->assertSee('Tambah Pengguna')
            ->assertSee('action="'.route('users.store').'"', false);

        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'Siti Petugas Baru',
            'email' => 'siti.baru@smpd.test',
            'role' => 'petugas',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $created = User::where('email', 'siti.baru@smpd.test')->first();
        $this->assertNotNull($created);
        $this->assertSame('Siti Petugas Baru', $created->name);
        $this->assertSame('petugas', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));
    }

    public function test_store_validates_required_unique_role_and_password_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->from(route('users.create'))
            ->post(route('users.store'), [
                'name' => '',
                'email' => $this->petugas->email,
                'role' => 'superadmin',
                'password' => 'rahasia123',
                'password_confirmation' => 'tidak-sama',
            ]);

        $response->assertRedirect(route('users.create'));
        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_admin_can_edit_and_update_user_with_or_without_password(): void
    {
        $target = User::factory()->petugas()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@smpd.test',
            'password' => Hash::make('sandi-lama-123'),
        ]);

        $this->actingAs($this->admin)
            ->get(route('users.edit', $target))
            ->assertOk()
            ->assertViewIs('users.edit')
            ->assertSee('Nama Lama')
            ->assertSee('action="'.route('users.update', $target).'"', false);

        // Update without changing password
        $this->actingAs($this->admin)
            ->put(route('users.update', $target), [
                'name' => 'Nama Baru',
                'email' => 'baru@smpd.test',
                'role' => 'admin',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertSame('Nama Baru', $target->name);
        $this->assertSame('baru@smpd.test', $target->email);
        $this->assertSame('admin', $target->role);
        $this->assertTrue(Hash::check('sandi-lama-123', $target->password));

        // Update with a new password
        $this->actingAs($this->admin)
            ->put(route('users.update', $target), [
                'name' => 'Nama Baru',
                'email' => 'baru@smpd.test',
                'role' => 'petugas',
                'password' => 'sandi-baru-456',
                'password_confirmation' => 'sandi-baru-456',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertSame('petugas', $target->role);
        $this->assertTrue(Hash::check('sandi-baru-456', $target->password));
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $response = $this->actingAs($this->admin)
            ->from(route('users.edit', $this->admin))
            ->put(route('users.update', $this->admin), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'role' => 'petugas',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertRedirect(route('users.edit', $this->admin));
        $response->assertSessionHasErrors('role');
        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    public function test_admin_can_delete_other_user_and_delete_button_is_shown_only_for_others(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.index'));

        $response->assertOk();
        $response->assertSee('data-title="Hapus Pengguna?"', false);
        $response->assertSee('data-action="'.route('users.destroy', $this->petugas).'"', false);
        $response->assertDontSee('data-action="'.route('users.destroy', $this->admin).'"', false);

        $deleteResponse = $this->actingAs($this->admin)
            ->delete(route('users.destroy', $this->petugas));

        $deleteResponse->assertRedirect(route('users.index'));
        $deleteResponse->assertSessionHas('success');
        $this->assertModelMissing($this->petugas);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $response = $this->actingAs($this->admin)
            ->delete(route('users.destroy', $this->admin));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');
        $this->assertModelExists($this->admin);
    }
}
