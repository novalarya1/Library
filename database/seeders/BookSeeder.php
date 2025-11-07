<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Author;
use App\Models\BookCategory;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $authorIds = Author::pluck('id')->toArray();
        $categoryIds = BookCategory::pluck('id')->toArray();

        $statuses = ['available', 'rented', 'reserved'];
        $locations = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Medan'];

        $total = 100000;
        $batchSize = 5000;
        $batches = ceil($total / $batchSize);

        for ($i = 1; $i <= $batches; $i++) {
            $books = [];

            for ($j = 0; $j < $batchSize; $j++) {
                $title = $faker->sentence(3);
                $books[] = [
                    'title' => $title,
                    'slug' => Str::slug($title) . '-' . Str::random(5),
                    'author_id' => $authorIds[array_rand($authorIds)],
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'published_year' => $faker->year(),
                    'availability_status' => $statuses[array_rand($statuses)],
                    'store_location' => $locations[array_rand($locations)],
                    'price' => $faker->numberBetween(10000, 250000),
                    'description' => $faker->optional(0.7)->paragraph(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('books')->insert($books);
        }

        $this->command->info("✅ Seeder Books selesai, semua kolom terisi dengan benar!");
    }
}
