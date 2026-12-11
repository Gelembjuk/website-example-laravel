<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_category_id' => ProductCategory::factory(),
            'name' => ucwords(rtrim(fake()->unique()->sentence(3), '.')),
            'sku' => fake()->unique()->bothify('SKU-####-??'),
            'description' => fake()->paragraph()."\n\n".fake()->paragraph(),
            'price' => fake()->numberBetween(5, 120) * 100 - 1,
            'compare_at_price' => null,
            'stock' => fake()->numberBetween(5, 50),
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => ['stock' => 0]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => ['is_featured' => true]);
    }

    public function onSale(): static
    {
        return $this->state(fn (array $attributes) => [
            'compare_at_price' => (int) round($attributes['price'] * 1.25),
        ]);
    }
}
