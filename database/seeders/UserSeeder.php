<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $this->command->info('⏳ Seeding 5,000 Users...');
        
        User::factory()->count(5000)->create();
        
        $this->command->info('✅ Seeding Users Selesai.');
    }
}
