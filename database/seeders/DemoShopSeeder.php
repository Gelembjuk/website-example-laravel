<?php

namespace Database\Seeders;

use App\Actions\Shop\MarkOrderPaid;
use App\Enums\OrderStatus;
use App\Events\OrderPaid;
use App\Events\OrderPlaced;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

class DemoShopSeeder extends Seeder
{
    public function run(): void
    {
        // Demo orders must not email anybody.
        Event::fake([OrderPlaced::class, OrderPaid::class]);

        $catalogue = [
            'Mugs' => [
                ['Morning Mug', 2400, 'A big, heavy mug for the first coffee of the day. Holds 400 ml.', true],
                ['Espresso Cup', 1600, 'Small, thick-walled, keeps the espresso hot.', false],
                ['Travel Tumbler', 2900, 'Stoneware tumbler with a cork lid.', true],
            ],
            'Bowls' => [
                ['Breakfast Bowl', 2200, 'Deep enough for porridge, wide enough for salad.', false],
                ['Serving Bowl', 5400, 'A large bowl for the middle of the table.', true],
                ['Nesting Bowls (set of 3)', 6900, 'Three sizes that stack into one.', false],
            ],
            'Plates' => [
                ['Dinner Plate', 2600, 'A 27 cm plate with a matte glaze and a glossy rim.', false],
                ['Side Plate', 1800, 'For bread, cake or a small salad.', false],
            ],
            'Vases' => [
                ['Bud Vase', 1900, 'For a single flower or a few twigs.', true],
                ['Tall Vase', 7800, 'Hand-thrown, 35 cm tall.', false],
            ],
        ];

        // Each category has its own picture (mug, bowl, plate, vase) in two glazes, taken in turn.
        $shapes = ['Mugs' => 'mug', 'Bowls' => 'bowl', 'Plates' => 'plate', 'Vases' => 'vase'];
        $n = 0;

        foreach (array_keys($catalogue) as $sortOrder => $categoryName) {
            $category = ProductCategory::create(['name' => $categoryName, 'sort_order' => $sortOrder]);

            foreach ($catalogue[$categoryName] as [$name, $price, $description, $featured]) {
                $n++;
                Product::factory()->for($category, 'category')->create([
                    'name' => $name,
                    'price' => $price,
                    'description' => $description."\n\nEvery piece is made by hand, so each one is a little different.",
                    'is_featured' => $featured,
                    'image' => $this->demoImage($shapes[$categoryName].'-'.(($n % 2) + 1).'.svg'),
                ]);
            }
        }

        // A few shop states worth seeing in the admin panel.
        Product::query()->where('name', 'Tall Vase')->update(['stock' => 0]);
        Product::query()->where('name', 'Serving Bowl')->update(['compare_at_price' => 6500]);
        Product::factory()->inactive()->for(ProductCategory::query()->firstOrFail(), 'category')->create(['name' => 'Prototype Mug (hidden)']);

        $customer = User::query()->where('email', 'customer@example.com')->firstOrFail();
        $products = Product::query()->active()->get();

        foreach (range(1, 6) as $i) {
            $lines = $products->random(random_int(1, 3));
            $subtotal = 0;

            $order = Order::factory()->create([
                'user_id' => $i <= 3 ? $customer->id : null,
                'customer_name' => $i <= 3 ? $customer->name : fake()->name(),
                'customer_email' => $i <= 3 ? $customer->email : fake()->safeEmail(),
                'created_at' => now()->subDays(7 - $i),
            ]);

            foreach ($lines as $product) {
                $quantity = random_int(1, 2);
                $subtotal += $product->price * $quantity;
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => $product->price * $quantity,
                ]);
            }

            $shipping = $subtotal >= (int) config('shop.shipping.free_from') ? 0 : (int) config('shop.shipping.flat_rate');
            $order->update(['subtotal' => $subtotal, 'shipping_total' => $shipping, 'total' => $subtotal + $shipping]);

            if ($i <= 4) {
                app(MarkOrderPaid::class)->handle($order);
            }

            if ($i <= 2) {
                $order->update(['status' => OrderStatus::Completed]);
            }
        }
    }

    /**
     * Puts a demo picture (database/seeders/demo-images) on the public disk, where uploads from
     * the admin panel go, and returns its path for the product's image column.
     */
    private function demoImage(string $file): string
    {
        $path = 'products/demo/'.$file;

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, (string) file_get_contents(__DIR__.'/demo-images/'.$file));
        }

        return $path;
    }
}
