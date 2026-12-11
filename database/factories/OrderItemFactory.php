<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 3);
        $price = fake()->numberBetween(5, 60) * 100;

        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'product_name' => ucwords(rtrim(fake()->sentence(3), '.')),
            'product_sku' => fake()->bothify('SKU-####-??'),
            'unit_price' => $price,
            'quantity' => $quantity,
            'line_total' => $price * $quantity,
        ];
    }
}
