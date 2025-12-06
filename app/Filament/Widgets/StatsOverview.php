<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Orders', \App\Models\Order::where('status', '!=', 'incomplete')->count())
                ->description('All orders except incomplete')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),
            Stat::make('Pending Orders', \App\Models\Order::where('status', 'pending')->count())
                ->description('Orders waiting for processing')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Completed Orders', \App\Models\Order::where('status', 'completed')->count())
                ->description('Successfully delivered orders')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Incomplete Orders', \App\Models\Order::where('status', 'incomplete')->count())
                ->description('Draft orders / Abandoned carts')
                ->descriptionIcon('heroicon-m-archive-box-arrow-down')
                ->color('gray'),
            Stat::make('Total Products', \App\Models\Product::count())
                ->description('Total products in catalog')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),
            Stat::make('Total Earnings', \App\Models\Setting::first()->currency_symbol . ' ' . number_format(\App\Models\Order::where('status', 'completed')->sum('total'), 2))
                ->description('Total revenue from completed orders')
                ->descriptionIcon('heroicon-m-currency-bangladeshi')
                ->color('success'),
        ];
    }
}
