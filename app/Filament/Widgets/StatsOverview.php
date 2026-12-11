<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Post;
use App\Support\Money;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /**
     * @return list<Stat>
     */
    protected function getStats(): array
    {
        $stats = [];

        if (config('site.modules.shop')) {
            $revenue = (int) Order::query()
                ->where('payment_status', PaymentStatus::Paid)
                ->where('paid_at', '>=', now()->subDays(30))
                ->sum('total');

            $stats[] = Stat::make(__('Revenue, last 30 days'), Money::format($revenue));
            $stats[] = Stat::make(__('Orders to handle'), Order::query()->whereIn('status', [OrderStatus::Pending, OrderStatus::Processing])->count())
                ->description(__('Pending or processing'));
        }

        if (config('site.modules.blog')) {
            $stats[] = Stat::make(__('Published posts'), Post::query()->published()->count());
        }

        if (config('site.modules.contact')) {
            $stats[] = Stat::make(__('Unread messages'), ContactMessage::query()->whereNull('read_at')->count());
        }

        return $stats;
    }
}
