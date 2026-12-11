<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * One policy for both sides: the customer's account pages and the admin
 * panel (Filament asks the same policy before showing a page or an action).
 */
class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    /**
     * Customers see their own orders; administrators see all of them.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->is_admin || $order->user_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->is_admin;
    }

    /**
     * Orders are never deleted: they are the shop's bookkeeping. Cancel instead.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }
}
