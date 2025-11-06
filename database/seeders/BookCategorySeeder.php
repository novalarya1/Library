<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BookCategory;

class BookCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $this->command->info('⏳ Seeding 3,000 Book Categories...');

        BookCategory::factory()->count(3000)->create();

        $this->command->info('✅ Seeding Book Categories Selesai.');
    }
}
