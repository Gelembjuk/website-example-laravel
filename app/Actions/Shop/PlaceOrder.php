<?php

namespace App\Actions\Shop;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderPlaced;
use App\Exceptions\OutOfStockException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\Cart;
use App\Services\Cart\CartLine;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Turns the cart into an order.
 *
 * Everything happens in one transaction with the product rows locked, so two
 * customers can never buy the last item twice. Prices come from the database,
 * never from the browser.
 */
class PlaceOrder
{
    public function __construct(private readonly Cart $cart) {}

    /**
     * @throws OutOfStockException
     */
    public function handle(CheckoutData $data, ?User $user = null): Order
    {
        if ($this->cart->isEmpty()) {
            throw new InvalidArgumentException('The cart is empty.');
        }

        $lines = $this->cart->lines();

        $order = DB::transaction(function () use ($data, $user, $lines): Order {
            $products = Product::query()
                ->whereKey($lines->map(fn (CartLine $line): int => $line->product->id))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $items = [];

            foreach ($lines as $line) {
                $product = $products->get($line->product->id);

                if (! $product instanceof Product || ! $product->is_active || $product->stock < $line->quantity) {
                    throw OutOfStockException::for($line->product->name);
                }

                $product->decrement('stock', $line->quantity);

                $lineTotal = $product->price * $line->quantity;
                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $line->quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $shipping = $this->cart->shippingFor($subtotal);

            $order = Order::create([
                'user_id' => $user?->id,
                'status' => OrderStatus::Pending,
                'payment_method' => $data->paymentMethod,
                'payment_status' => PaymentStatus::Unpaid,
                'customer_name' => $data->name,
                'customer_email' => $data->email,
                'customer_phone' => $data->phone,
                'shipping_address' => $data->address,
                'shipping_city' => $data->city,
                'shipping_postcode' => $data->postcode,
                'shipping_country' => $data->country,
                'notes' => $data->notes,
                'currency' => config('shop.currency'),
                'subtotal' => $subtotal,
                'shipping_total' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        $this->cart->clear();

        // Listeners (emails) are queued and run after the transaction has committed.
        OrderPlaced::dispatch($order);

        return $order;
    }
}
