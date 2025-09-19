<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\Customer;

class BusinessStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $revenue = Order::sum('total');
        $newCustomers = Customer::where('created_at', '>=', now()->subMonth())->count();
        $newOrders = Order::where('created_at', '>=', now()->subMonth())->count();
        $totalCustomers = Customer::count();

        return [
            Stat::make('Revenue', '$' . number_format($revenue, 2))
                ->description('32k increase')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('New customers', $newCustomers)
                ->description('3% decrease')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('New orders', $newOrders)
                ->description('7% increase')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Total customers', $totalCustomers),
        ];
    }
}
