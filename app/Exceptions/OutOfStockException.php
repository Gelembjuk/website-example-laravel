<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a product ran out between adding it to the cart and paying.
 */
class OutOfStockException extends RuntimeException
{
    public static function for(string $productName): self
    {
        return new self(__('Sorry, :product is no longer available in that quantity.', ['product' => $productName]));
    }
}
