<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\MembershipType;
use Illuminate\Database\Seeder;

/**
 * Data contoh anggota perpustakaan beserta nomor kartu.
 * Format nomor selaras dengan generator di MemberController.
 *
 * Aman dijalankan berulang kali (firstOrCreate berdasarkan membership_number).
 */
class MemberSeeder extends Seeder
{
    public function run(): void
    {
        if (MembershipType::count() === 0) {
            $this->call(MembershipTypeSeeder::class);
        }

        $types = MembershipType::pluck('id', 'name');

        $members = [
            [
                'membership_number' => 'AGT-2026-0001',
                'card_number' => 'KARTU-2026-0001',
                'name' => 'Rizky Pratama',
                'identity_number' => '3273011504990001',
                'email' => 'rizky.pratama@example.test',
                'phone' => '081234560001',
                'address' => 'Jl. Merdeka No. 12, Bandung, Jawa Barat',
                'join_date' => '2026-01-10',
                'membership_type' => 'Reguler',
                'status' => 'active',
            ],
            [
                'membership_number' => 'AGT-2026-0002',
                'card_number' => 'KARTU-2026-0002',
                'name' => 'Nadia Putri Lestari',
                'identity_number' => '3273014807030002',
                'email' => 'nadia.putri@example.test',
                'phone' => '081234560002',
                'address' => 'Jl. Dipatiukur No. 45, Bandung, Jawa Barat',
                'join_date' => '2026-02-14',
                'membership_type' => 'Pelajar / Mahasiswa',
                'status' => 'active',
            ],
            [
                'membership_number' => 'AGT-2026-0003',
                'card_number' => 'KARTU-2026-0003',
                'name' => 'Dr. Hendra Wijaya',
                'identity_number' => '3273012208850003',
                'email' => 'hendra.wijaya@example.test',
                'phone' => '081234560003',
                'address' => 'Jl. Ganesha No. 8, Bandung, Jawa Barat',
                'join_date' => '2026-03-05',
                'membership_type' => 'Guru / Dosen',
                'status' => 'active',
            ],
            [
                'membership_number' => 'AGT-2026-0004',
                'card_number' => 'KARTU-2026-0004',
                'name' => 'Fajar Nugroho',
                'identity_number' => '3273010912020004',
                'email' => 'fajar.nugroho@example.test',
                'phone' => '081234560004',
                'address' => 'Jl. Soekarno-Hatta No. 120, Bandung, Jawa Barat',
                'join_date' => '2026-04-20',
                'membership_type' => 'Pelajar / Mahasiswa',
                'status' => 'active',
            ],
            [
                'membership_number' => 'AGT-2026-0005',
                'card_number' => 'KARTU-2026-0005',
                'name' => 'Dewi Kusuma Wardani',
                'identity_number' => '3273016305940005',
                'email' => 'dewi.kusuma@example.test',
                'phone' => '081234560005',
                'address' => 'Jl. Cihampelas No. 77, Bandung, Jawa Barat',
                'join_date' => '2025-08-18',
                'membership_type' => 'Reguler',
                'status' => 'inactive',
            ],
        ];

        foreach ($members as $item) {
            $typeId = $types->get($item['membership_type']);

            if (! $typeId) {
                continue;
            }

            Member::firstOrCreate(
                ['membership_number' => $item['membership_number']],
                [
                    'card_number' => $item['card_number'],
                    'name' => $item['name'],
                    'identity_number' => $item['identity_number'],
                    'email' => $item['email'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],
                    'join_date' => $item['join_date'],
                    'membership_type_id' => $typeId,
                    'photo' => null,
                    'status' => $item['status'],
                ],
            );
        }
    }
}
