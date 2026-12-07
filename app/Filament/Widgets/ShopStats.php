<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget as Base;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopStats extends Base
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $paid = fn () => Order::where('payment_status', 'paid');
        $trend = collect(range(13, 0))->map(fn ($d) => (int) Order::where('payment_status', 'paid')->whereDate('paid_at', now()->subDays($d))->sum('total'))->all();
        $month = (int) $paid()->where('paid_at', '>=', now()->startOfMonth())->sum('total');
        $count = $paid()->where('paid_at', '>=', now()->startOfMonth())->count();
        $low = Product::where('is_active', true)->where('track_stock', true)->where('stock', '<=', 5)->count();
        $missingAlt = Asset::where(fn ($w) => $w->whereNull('alt')->orWhere('alt', '{}'))->count();
        return [
            Stat::make('Sales this month', rupiah($month))->description($count.' paid orders · avg '.rupiah($count ? $month / $count : 0))->chart($trend)->color('success')->url(url('admin/orders')),
            Stat::make('Orders to handle', Order::whereIn('status', ['pending', 'paid', 'processing'])->count())->description(Order::where('status', 'pending')->count().' awaiting payment')->color('warning')->url(url('admin/orders?activeTab=todo')),
            Stat::make('Low stock', $low)->description('Products with 5 or fewer left')->color($low ? 'danger' : 'success')->url(url('admin/products?tableFilters[low][isActive]=true')),
            Stat::make('Products live', Product::where('is_active', true)->count()),
            Stat::make('New enquiries', Inquiry::where('status', 'new')->count())->color('gray')->url(url('admin/inquiries')),
            Stat::make('Newsletter subscribers', Subscriber::count())->description($missingAlt ? $missingAlt.' images missing alt text' : 'All images have alt text'),
        ];
    }
}
