<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => Str::of($this->faker->paragraph)->limit(10)->value(),
            'is_available' => rand(0, 1),
            'published_at' => date('Y-m-d H:i:s'),
            'status' => rand(1, 3),
            'price' => rand(1, 100000),
            // Aula 04.18
            'title' => Str::of($this->faker->paragraph)->limit(40)->value(),
            'subtitle' => Str::of($this->faker->paragraph)->limit(70)->value(),
            'author' => User::factory(),
        ];
    }
}
