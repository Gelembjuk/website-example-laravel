<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderPaid;
use App\Filament\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(admin());
});

test('an admin can mark a bank transfer order as paid', function () {
    Event::fake([OrderPaid::class]);
    $order = Order::factory()->has(OrderItem::factory(), 'items')->create();

    Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
        ->callAction('markPaid');

    expect($order->fresh())
        ->payment_status->toBe(PaymentStatus::Paid)
        ->status->toBe(OrderStatus::Processing);

    Event::assertDispatched(OrderPaid::class);
});

test('an admin can change the status of an order', function () {
    $order = Order::factory()->paid()->create();

    Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
        ->callAction('changeStatus', data: ['status' => OrderStatus::Shipped->value])
        ->assertHasNoActionErrors();

    expect($order->fresh()->status)->toBe(OrderStatus::Shipped);
});

test('opening a contact message marks it as read', function () {
    $message = ContactMessage::factory()->create();

    Livewire::test(ViewContactMessage::class, ['record' => $message->getRouteKey()]);

    expect($message->fresh()->read_at)->not->toBeNull();
});
