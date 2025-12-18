<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'published_year' => $this->faker->year(),
            'isbn' => $this->faker->isbn13(),
            'description' => $this->faker->paragraph(),
            'total_pages' => $this->faker->numberBetween(100, 500),
            'status' => $this->faker->randomElement(['want_to_read', 'reading', 'completed']),
            'rating' => $this->faker->optional()->numberBetween(1, 5),
            'started_reading_at' => $this->faker->optional()->date(),
            'finished_reading_at' => $this->faker->optional()->date(),
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
        ];
    }
}
