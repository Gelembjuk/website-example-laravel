<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $paragraphs = collect(range(1, 6))->map(fn (): string => fake()->paragraph())->all();

        return [
            'author_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => rtrim(fake()->unique()->sentence(5), '.'),
            'excerpt' => fake()->sentence(18),
            'body' => implode("\n\n", [
                $paragraphs[0],
                '## '.rtrim(fake()->sentence(3), '.'),
                $paragraphs[1],
                '- '.fake()->sentence()."\n- ".fake()->sentence()."\n- ".fake()->sentence(),
                $paragraphs[2],
                '> '.fake()->sentence(12),
                ...array_slice($paragraphs, 3),
            ]),
            'meta_description' => fake()->sentence(),
            'published_at' => fake()->dateTimeBetween('-6 months', '-1 day'),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => ['published_at' => now()->addWeek()]);
    }
}
