<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Models\Book;
use App\Models\User;
use Faker\Factory as Faker;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info("🧹 Membersihkan cache sebelum seeding...");
        Artisan::call('optimize:clear');

        $faker = Faker::create();
        $total = 500000;
        $batchSize = 5000;
        $batches = ceil($total / $batchSize);

        $this->command->info("⚡ Memulai seeding {$total} Ratings dalam {$batches} batch...");

        $bookIds = Book::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();

        $this->command->info("📚 Total Books: " . count($bookIds) . " | 👤 Total Users: " . count($userIds));

        for ($i = 1; $i <= $batches; $i++) {
            $this->command->info("➡️  Batch {$i}/{$batches}");

            $insertData = [];

            for ($j = 0; $j < $batchSize; $j++) {
                $insertData[] = [
                    'book_id' => $bookIds[array_rand($bookIds)],
                    'user_id' => $userIds[array_rand($userIds)],
                    'score' => $faker->numberBetween(1, 10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            try {
                DB::table('ratings')->insert($insertData);
            } catch (\Illuminate\Database\QueryException $e) {
                if (str_contains($e->getMessage(), 'Duplicate entry')) {
                    $this->command->warn("⚠️  Batch {$i} ada duplikat, skip.");
                    continue;
                }
                throw $e;
            }

            unset($insertData);
            gc_collect_cycles();
        }

        $this->command->info("🧽 Membersihkan cache setelah seeding...");
        Artisan::call('optimize:clear');

        $this->command->info("✅ Selesai seeding 500.000 Ratings tanpa error besar!");
    }
}