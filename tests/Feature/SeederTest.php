<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_seeder_creates_admin_and_petugas_accounts(): void
    {
        $this->seed(UserSeeder::class);

        $this->assertDatabaseCount('users', 4);

        $admin = User::where('email', 'admin@smpd.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@smpd.test')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('Administrator', $admin->name);
        $this->assertTrue(Hash::check('password', $admin->password));

        $this->assertSame('petugas', $petugas->role);
        $this->assertSame('Petugas Perpustakaan', $petugas->name);
        $this->assertTrue(Hash::check('password', $petugas->password));

        $this->assertDatabaseHas('users', ['email' => 'petugas.katalog@smpd.test', 'role' => 'petugas']);
        $this->assertDatabaseHas('users', ['email' => 'petugas.layanan@smpd.test', 'role' => 'petugas']);
    }

    public function test_database_seeder_populates_all_modules_with_three_to_five_rows(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('publishers', 5);
        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('authors', 5);
        $this->assertDatabaseCount('books', 5);
        $this->assertDatabaseCount('membership_types', 3);
        $this->assertDatabaseCount('members', 5);
        $this->assertDatabaseCount('facilities', 5);
        $this->assertDatabaseCount('reading_areas', 4);

        $this->assertDatabaseHas('users', ['email' => 'admin@smpd.test', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'petugas@smpd.test', 'role' => 'petugas']);

        // Pastikan seluruh buku hanya berelasi ke publisher bertipe 'publisher'.
        $booksWithInvalidPublisher = Book::whereHas('publisher', fn ($q) => $q->where('type', '!=', 'publisher'))->count();
        $this->assertSame(0, $booksWithInvalidPublisher);

        // Pastikan tabel pivot terisi.
        $this->assertGreaterThan(0, DB::table('book_authors')->count());
        $this->assertGreaterThan(0, DB::table('area_facilities')->count());
    }

    public function test_running_seeders_repeatedly_does_not_duplicate_data(): void
    {
        $this->seed();

        $countsBefore = [
            'users' => DB::table('users')->count(),
            'publishers' => DB::table('publishers')->count(),
            'categories' => DB::table('categories')->count(),
            'authors' => DB::table('authors')->count(),
            'books' => DB::table('books')->count(),
            'book_authors' => DB::table('book_authors')->count(),
            'membership_types' => DB::table('membership_types')->count(),
            'members' => DB::table('members')->count(),
            'facilities' => DB::table('facilities')->count(),
            'reading_areas' => DB::table('reading_areas')->count(),
            'area_facilities' => DB::table('area_facilities')->count(),
        ];

        $userIdsBefore = User::orderBy('id')->pluck('id', 'email')->all();

        $this->seed(UserSeeder::class);
        $this->seed();

        $countsAfter = [
            'users' => DB::table('users')->count(),
            'publishers' => DB::table('publishers')->count(),
            'categories' => DB::table('categories')->count(),
            'authors' => DB::table('authors')->count(),
            'books' => DB::table('books')->count(),
            'book_authors' => DB::table('book_authors')->count(),
            'membership_types' => DB::table('membership_types')->count(),
            'members' => DB::table('members')->count(),
            'facilities' => DB::table('facilities')->count(),
            'reading_areas' => DB::table('reading_areas')->count(),
            'area_facilities' => DB::table('area_facilities')->count(),
        ];

        $this->assertSame($countsBefore, $countsAfter);
        $this->assertSame($userIdsBefore, User::orderBy('id')->pluck('id', 'email')->all());
    }

    public function test_reseeding_restores_roles_and_keeps_other_users_untouched(): void
    {
        $this->seed(UserSeeder::class);
        $other = User::factory()->petugas()->create(['email' => 'lain@smpd.test']);

        User::where('email', 'admin@smpd.test')->update(['role' => 'petugas']);

        $this->seed(UserSeeder::class);

        $this->assertSame('admin', User::where('email', 'admin@smpd.test')->value('role'));
        $this->assertSame('petugas', User::where('email', 'petugas@smpd.test')->value('role'));
        $this->assertSame('petugas', $other->fresh()->role);
        $this->assertDatabaseCount('users', 5);
    }
}
