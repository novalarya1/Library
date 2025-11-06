<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use App\Models\Author;
use App\Models\BookCategory;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info("🧹 Membersihkan cache sebelum seeding Books...");
        Artisan::call('optimize:clear');

        $faker = Faker::create();
        $total = 100000; // total data
        $batchSize = 5000; // jumlah insert per batch
        $batches = ceil($total / $batchSize);

        $this->command->info("⚡ Memulai seeding {$total} Books dalam {$batches} batch...");

        $authorIds = Author::pluck('id')->toArray();
        $categoryIds = BookCategory::pluck('id')->toArray();

        $this->command->info("✍️  Total Author: " . count($authorIds) . " | 📂 Total Category: " . count($categoryIds));

        for ($i = 1; $i <= $batches; $i++) {
            $this->command->info("➡️  Batch {$i}/{$batches}");

            $books = [];

            for ($j = 0; $j < $batchSize; $j++) {
                $title = $faker->sentence(3);
                $books[] = [
                    'title' => $title,
                    'slug' => Str::slug($title) . '-' . Str::random(5),
                    'author_id' => $authorIds[array_rand($authorIds)],
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'published_year' => $faker->year(),
                    'price' => $faker->numberBetween(10000, 250000),
                    'description' => $faker->optional(0.7)->paragraph(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('books')->insert($books);
            unset($books);
            gc_collect_cycles();
        }

        $this->command->info("🧽 Membersihkan cache setelah seeding...");
        Artisan::call('optimize:clear');

        $this->command->info("✅ Selesai seeding 100.000 Books tanpa error!");
    }
}
