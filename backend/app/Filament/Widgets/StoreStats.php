<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Support\Money;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $month = now()->startOfMonth();
        $revenue = fn (string $currency) => (int) Order::where('currency', $currency)
            ->where('payment_status', PaymentStatus::Paid)->where('created_at', '>=', $month)->sum('total');

        $low = Product::where('is_active', true)->where('stock', '<=', config('store.low_stock_threshold'))->count();

        return [
            Stat::make('مبيعات الشهر', Money::formatCurrency($revenue('SAR'), 'SAR'))->description('الطلبات المدفوعة فقط'),
            Stat::make('طلبات النهارده', Order::whereDate('created_at', today())->count()),
            Stat::make('بانتظار التأكيد', Order::where('status', OrderStatus::Pending)->count())
                ->color('warning')->url(route('filament.admin.resources.orders.index', ['filters' => ['status' => ['value' => 'pending']]])),
            Stat::make('مخزون قليل', $low)->description('منتجات فاضل منها '.config('store.low_stock_threshold').' أو أقل')
                ->color($low ? 'danger' : 'success'),
        ];
    }
}
