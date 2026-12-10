<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    private const GENRES = [
        'encyclopedia',
        'comedy',
        'adventure',
        'history',
        'other',
    ];

    public function definition(): array
    {
        return [
            'id' => fake()->unique()->isbn13(),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'genre' => fake()->randomElement(self::GENRES),
            'price' => fake()->randomFloat(2, 1, 120),
            'number_of_copies' => fake()->numberBetween(0, 25),
            'number_of_pages' => fake()->numberBetween(50, 900),
            'description' => fake()->paragraph(),
            'cover_photo' => fake()->imageUrl(400, 600, 'books', true),
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn(array $attributes) => [
            'number_of_copies' => 0,
        ]);
    }

    public function withGenre(string $genre): static
    {
        return $this->state(fn(array $attributes) => [
            'genre' => $genre,
        ]);
    }
}
