<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

/**
 * Data referensi fasilitas perpustakaan.
 * Nilai kolom type selaras dengan daftar $commonTypes pada FacilityController.
 *
 * Aman dijalankan berulang kali (firstOrCreate berdasarkan name).
 */
class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Wi-Fi Perpustakaan',
                'type' => 'jaringan',
                'description' => 'Akses internet nirkabel berkecepatan tinggi untuk pengunjung terdaftar.',
                'status' => 'available',
            ],
            [
                'name' => 'AC Sentral',
                'type' => 'kenyamanan',
                'description' => 'Sistem pendingin ruangan terpusat agar suasana membaca tetap nyaman.',
                'status' => 'available',
            ],
            [
                'name' => 'Stopkontak Meja Baca',
                'type' => 'kelistrikan',
                'description' => 'Colokan listrik yang tersedia pada setiap meja baca untuk laptop dan gawai.',
                'status' => 'available',
            ],
            [
                'name' => 'Komputer Katalog OPAC',
                'type' => 'elektronik',
                'description' => 'Terminal komputer untuk pencarian koleksi buku secara cepat.',
                'status' => 'available',
            ],
            [
                'name' => 'Loker Penitipan Tas',
                'type' => 'penyimpanan',
                'description' => 'Loker terkunci untuk penitipan tas dan barang bawaan pengunjung (sedang perawatan).',
                'status' => 'unavailable',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }
    }
}
