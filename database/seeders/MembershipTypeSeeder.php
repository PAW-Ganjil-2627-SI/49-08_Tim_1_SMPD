<?php

namespace Database\Seeders;

use App\Models\MembershipType;
use Illuminate\Database\Seeder;

/**
 * Data referensi jenis keanggotaan perpustakaan.
 * Selaras dengan daftar default pada MemberController.
 *
 * Aman dijalankan berulang kali (firstOrCreate).
 */
class MembershipTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Reguler',
                'description' => 'Keanggotaan umum standar perpustakaan',
                'duration_months' => 12,
                'max_borrowed_books' => 3,
            ],
            [
                'name' => 'Pelajar / Mahasiswa',
                'description' => 'Pelajar dan mahasiswa dengan kartu pelajar/KTM',
                'duration_months' => 12,
                'max_borrowed_books' => 5,
            ],
            [
                'name' => 'Guru / Dosen',
                'description' => 'Tenaga pengajar dan civitas akademika',
                'duration_months' => 24,
                'max_borrowed_books' => 10,
            ],
        ];

        foreach ($types as $type) {
            MembershipType::firstOrCreate(
                ['name' => $type['name']],
                $type,
            );
        }
    }
}
