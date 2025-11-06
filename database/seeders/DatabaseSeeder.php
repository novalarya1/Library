<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents; 

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class, 
            AuthorSeeder::class,
            BookCategorySeeder::class,
        ]);
    
        $this->call([
            BookSeeder::class,
            RatingSeeder::class,
        ]);
        
        $this->command->info('✅ Seluruh proses seeding telah Selesai. Total 604.000+ data telah dimasukkan.');
    }
}