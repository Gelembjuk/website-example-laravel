<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucwords(rtrim(fake()->unique()->sentence(2), '.')),
            'body' => collect(range(1, 4))->map(fn (): string => fake()->paragraph())->implode("\n\n"),
            'meta_description' => fake()->sentence(),
            'is_published' => true,
            'show_in_menu' => false,
            'show_in_footer' => false,
            'sort_order' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }

    public function inMenu(): static
    {
        return $this->state(fn (array $attributes) => ['show_in_menu' => true]);
    }

    public function inFooter(): static
    {
        return $this->state(fn (array $attributes) => ['show_in_footer' => true]);
    }
}
