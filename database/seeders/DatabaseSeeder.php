<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PublisherSeeder::class,
            BookReferenceSeeder::class,
            BookSeeder::class,
            MembershipTypeSeeder::class,
            MemberSeeder::class,
            FacilitySeeder::class,
            ReadingAreaSeeder::class,
        ]);
    }
}
