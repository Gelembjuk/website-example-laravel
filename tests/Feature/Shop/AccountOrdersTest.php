<?php

use App\Models\Order;
use App\Models\User;

test('customers see their own orders', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();

    $this->actingAs($user)
        ->get(route('account.orders.index'))
        ->assertOk()
        ->assertSee($order->number);

    $this->get(route('account.orders.show', $order))->assertOk();
});

test("customers cannot see someone else's order", function () {
    $order = Order::factory()->for(User::factory())->create();

    $this->actingAs(User::factory()->create())
        ->get(route('account.orders.show', $order))
        ->assertForbidden();
});
