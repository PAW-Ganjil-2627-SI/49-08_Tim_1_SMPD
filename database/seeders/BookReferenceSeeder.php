<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Seeder;

/**
 * Data referensi katalog buku (kategori dan pengarang).
 *
 * Dipanggil oleh DatabaseSeeder setelah PublisherSeeder.
 * Jika dijalankan secara mandiri pada database kosong, penerbit akan
 * didelegasikan ke PublisherSeeder agar tidak terjadi duplikasi data.
 *
 * Aman dijalankan berulang kali (firstOrCreate: tidak membuat data ganda).
 */
class BookReferenceSeeder extends Seeder
{
    public function run(): void
    {
        if (Publisher::where('type', 'publisher')->doesntExist()) {
            $this->call(PublisherSeeder::class);
        }

        $categories = [
            [
                'name' => 'Fiksi',
                'description' => 'Novel, cerita pendek, dan karya sastra imajinatif Indonesia maupun terjemahan.',
            ],
            [
                'name' => 'Nonfiksi',
                'description' => 'Buku berbasis fakta mencakup biografi, esai, pengembangan diri, dan referensi umum.',
            ],
            [
                'name' => 'Sains',
                'description' => 'Literatur ilmu pengetahuan alam, fisika, biologi, kimia, dan astronomi populer.',
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Buku pemrograman, jaringan komputer, kecerdasan buatan, dan rekayasa perangkat lunak.',
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Catatan peristiwa masa lalu, sejarah Nusantara, dan peradaban dunia.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']],
            );
        }

        $authors = [
            [
                'name' => 'Andrea Hirata',
                'bio' => 'Penulis asal Belitung yang dikenal melalui tetralogi Laskar Pelangi.',
            ],
            [
                'name' => 'Tere Liye',
                'bio' => 'Novelis Indonesia produktif dengan karya bertema fiksi, petualangan, dan keluarga.',
            ],
            [
                'name' => 'Dee Lestari',
                'bio' => 'Penulis dan musisi Indonesia pencipta seri Supernova dan berbagai karya fiksi populer.',
            ],
            [
                'name' => 'Pramoedya Ananta Toer',
                'bio' => 'Sastrawan terkemuka Indonesia penulis Tetralogi Buru yang berlatar sejarah Nusantara.',
            ],
            [
                'name' => 'Onno W. Purbo',
                'bio' => 'Pakar teknologi informasi dan penulis aktif buku jaringan komputer serta perangkat lunak terbuka.',
            ],
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate(
                ['name' => $author['name']],
                ['bio' => $author['bio']],
            );
        }
    }
}
