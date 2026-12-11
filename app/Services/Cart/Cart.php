<?php

namespace App\Services\Cart;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * The visitor's shopping cart, kept in the session as [product id => quantity].
 *
 * Only ids and quantities are stored. Prices, names and stock are always read
 * fresh from the database, so a cart can never carry a stale or forged price.
 */
class Cart
{
    private const string SESSION_KEY = 'cart';

    /** @var Collection<int, CartLine>|null */
    private ?Collection $lines = null;

    public function __construct(private readonly Session $session) {}

    public function add(Product $product, int $quantity = 1): void
    {
        $this->put($product->id, $this->quantityOf($product) + $quantity);
    }

    public function update(Product $product, int $quantity): void
    {
        $this->put($product->id, $quantity);
    }

    public function remove(Product $product): void
    {
        $this->put($product->id, 0);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
        $this->lines = null;
    }

    public function quantityOf(Product $product): int
    {
        return $this->raw()[$product->id] ?? 0;
    }

    /**
     * Lines for products that still exist, are active and in stock. Quantities
     * are capped by the stock available right now.
     *
     * @return Collection<int, CartLine>
     */
    public function lines(): Collection
    {
        if ($this->lines !== null) {
            return $this->lines;
        }

        $raw = $this->raw();

        if ($raw === []) {
            return $this->lines = collect();
        }

        $products = Product::query()->active()->whereKey(array_keys($raw))->get()->keyBy('id');

        return $this->lines = collect($raw)
            ->map(function (int $quantity, int $productId) use ($products): ?CartLine {
                $product = $products->get($productId);

                if (! $product instanceof Product || ! $product->isInStock()) {
                    return null;
                }

                return new CartLine($product, min($quantity, $product->stock));
            })
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return (int) $this->lines()->sum(fn (CartLine $line): int => $line->quantity);
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    public function totals(): CartTotals
    {
        $subtotal = (int) $this->lines()->sum(fn (CartLine $line): int => $line->total());

        return new CartTotals($subtotal, $this->shippingFor($subtotal));
    }

    public function shippingFor(int $subtotal): int
    {
        $freeFrom = (int) config('shop.shipping.free_from');

        if ($subtotal === 0 || ($freeFrom > 0 && $subtotal >= $freeFrom)) {
            return 0;
        }

        return (int) config('shop.shipping.flat_rate');
    }

    private function put(int $productId, int $quantity): void
    {
        $raw = $this->raw();
        $quantity = min($quantity, (int) config('shop.max_quantity_per_item'));

        if ($quantity > 0) {
            $raw[$productId] = $quantity;
        } else {
            unset($raw[$productId]);
        }

        $this->session->put(self::SESSION_KEY, $raw);
        $this->lines = null;
    }

    /**
     * @return array<int, int>
     */
    private function raw(): array
    {
        $raw = $this->session->get(self::SESSION_KEY, []);

        return is_array($raw) ? array_map('intval', $raw) : [];
    }
}
