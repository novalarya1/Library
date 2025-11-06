<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;
use App\Models\User;

use App\Models\Author;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rating>
 */
class RatingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $usedPairs = [];

        do {
            $bookId = Book::inRandomOrder()->value('id');
            $userId = User::inRandomOrder()->value('id');
            $pairKey = "{$bookId}-{$userId}";
        } while (isset($usedPairs[$pairKey]));

        $usedPairs[$pairKey] = true;

        return [
            'book_id' => $bookId,
            'user_id' => $userId,
            'score' => $this->faker->numberBetween(1, 10),
        ];
    }
}
