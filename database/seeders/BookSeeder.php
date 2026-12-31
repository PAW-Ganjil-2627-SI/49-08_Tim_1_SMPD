<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Seeder;

/**
 * Data contoh katalog buku beserta relasi pivot ke pengarang (book_authors).
 *
 * Seluruh buku hanya berelasi dengan Publisher bertipe 'publisher' sesuai
 * aturan validasi pada BookController.
 *
 * Aman dijalankan berulang kali (firstOrCreate + sync).
 */
class BookSeeder extends Seeder
{
    public function run(): void
    {
        if (Publisher::where('type', 'publisher')->doesntExist()) {
            $this->call(PublisherSeeder::class);
        }

        if (Category::count() === 0 || Author::count() === 0) {
            $this->call(BookReferenceSeeder::class);
        }

        $categories = Category::pluck('id', 'name');
        $publishers = Publisher::where('type', 'publisher')->pluck('id', 'name');
        $authors = Author::pluck('id', 'name');

        $books = [
            [
                'title' => 'Laskar Pelangi',
                'isbn' => '9786020332956',
                'description' => 'Kisah perjuangan anak-anak Belitung dalam menggapai pendidikan di tengah keterbatasan.',
                'category' => 'Fiksi',
                'publisher' => 'Gramedia Pustaka Utama',
                'publication_year' => 2005,
                'stock' => 12,
                'status' => 'available',
                'authors' => ['Andrea Hirata'],
            ],
            [
                'title' => 'Bumi',
                'isbn' => '9786020301129',
                'description' => 'Petualangan tiga remaja di dunia paralel dengan kekuatan unik dan misteri kuno.',
                'category' => 'Sains',
                'publisher' => 'Gramedia Pustaka Utama',
                'publication_year' => 2014,
                'stock' => 8,
                'status' => 'available',
                'authors' => ['Tere Liye', 'Dee Lestari'],
            ],
            [
                'title' => 'Filosofi Kopi',
                'isbn' => '9789799625731',
                'description' => 'Kumpulan cerita dan prosa reflektif tentang kehidupan, pencarian makna, dan secangkir kopi.',
                'category' => 'Nonfiksi',
                'publisher' => 'Mizan Pustaka',
                'publication_year' => 2006,
                'stock' => 6,
                'status' => 'available',
                'authors' => ['Dee Lestari'],
            ],
            [
                'title' => 'Bumi Manusia',
                'isbn' => '9789799731234',
                'description' => 'Roman sejarah berlatar masa kolonial Hindia Belanda pada awal abad ke-20.',
                'category' => 'Sejarah',
                'publisher' => 'Mizan Pustaka',
                'publication_year' => 1980,
                'stock' => 0,
                'status' => 'unavailable',
                'authors' => ['Pramoedya Ananta Toer'],
            ],
            [
                'title' => 'Jaringan Komputer & Internet Mandiri',
                'isbn' => '9786022417821',
                'description' => 'Panduan praktis membangun, mengelola, dan mengamankan jaringan komputer berbasis open source.',
                'category' => 'Teknologi',
                'publisher' => 'Penerbit Erlangga',
                'publication_year' => 2022,
                'stock' => 10,
                'status' => 'available',
                'authors' => ['Onno W. Purbo'],
            ],
        ];

        foreach ($books as $item) {
            $categoryId = $categories->get($item['category']);
            $publisherId = $publishers->get($item['publisher']);

            if (! $categoryId || ! $publisherId) {
                continue;
            }

            $book = Book::firstOrCreate(
                ['isbn' => $item['isbn']],
                [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'category_id' => $categoryId,
                    'publisher_id' => $publisherId,
                    'publication_year' => $item['publication_year'],
                    'stock' => $item['stock'],
                    'cover_image' => null,
                    'status' => $item['status'],
                ],
            );

            $authorIds = collect($item['authors'])
                ->map(fn (string $name) => $authors->get($name))
                ->filter()
                ->values()
                ->all();

            $book->authors()->sync($authorIds);
        }
    }
}
