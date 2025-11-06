<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Author;
use App\Models\BookCategory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5), // unikkan slug
            'author_id' => Author::inRandomOrder()->value('id') ?? Author::factory(),
            'category_id' => \App\Models\BookCategory::inRandomOrder()->value('id') ?? \App\Models\BookCategory::factory(),
            'published_year' => $this->faker->year(),
            'price' => $this->faker->numberBetween(10000, 250000),
            'description' => $this->faker->optional(0.7)->paragraph(),
        ];
    }
}
