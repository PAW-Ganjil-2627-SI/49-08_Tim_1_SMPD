<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\ReadingArea;
use Illuminate\Database\Seeder;

/**
 * Data contoh area baca perpustakaan beserta relasi pivot ke fasilitas (area_facilities).
 *
 * Aman dijalankan berulang kali (firstOrCreate + sync).
 */
class ReadingAreaSeeder extends Seeder
{
    public function run(): void
    {
        if (Facility::count() === 0) {
            $this->call(FacilitySeeder::class);
        }

        $facilities = Facility::pluck('id', 'name');

        $areas = [
            [
                'name' => 'Ruang Baca Umum',
                'floor_number' => 1,
                'capacity' => 60,
                'description' => 'Area baca utama untuk pengunjung umum dengan meja panjang dan kursi ergonomis.',
                'status' => 'available',
                'facilities' => [
                    'Wi-Fi Perpustakaan',
                    'AC Sentral',
                    'Stopkontak Meja Baca',
                    'Komputer Katalog OPAC',
                ],
            ],
            [
                'name' => 'Ruang Baca Anak',
                'floor_number' => 1,
                'capacity' => 30,
                'description' => 'Area baca ramah anak dengan karpet empuk dan rak buku bergambar.',
                'status' => 'available',
                'facilities' => [
                    'AC Sentral',
                    'Loker Penitipan Tas',
                ],
            ],
            [
                'name' => 'Ruang Referensi & Riset',
                'floor_number' => 2,
                'capacity' => 40,
                'description' => 'Zona tenang khusus untuk membaca koleksi referensi, jurnal, dan penelitian.',
                'status' => 'available',
                'facilities' => [
                    'Wi-Fi Perpustakaan',
                    'AC Sentral',
                    'Stopkontak Meja Baca',
                    'Komputer Katalog OPAC',
                ],
            ],
            [
                'name' => 'Ruang Diskusi Kelompok',
                'floor_number' => 3,
                'capacity' => 20,
                'description' => 'Ruang kedap suara untuk diskusi kelompok (sedang ditutup untuk renovasi).',
                'status' => 'unavailable',
                'facilities' => [
                    'Wi-Fi Perpustakaan',
                    'AC Sentral',
                    'Stopkontak Meja Baca',
                ],
            ],
        ];

        foreach ($areas as $item) {
            $area = ReadingArea::firstOrCreate(
                ['name' => $item['name']],
                [
                    'floor_number' => $item['floor_number'],
                    'capacity' => $item['capacity'],
                    'description' => $item['description'],
                    'status' => $item['status'],
                ],
            );

            $facilityIds = collect($item['facilities'])
                ->map(fn (string $name) => $facilities->get($name))
                ->filter()
                ->values()
                ->all();

            $area->facilities()->sync($facilityIds);
        }
    }
}
