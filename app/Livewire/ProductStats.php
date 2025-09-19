<?php

namespace App\Livewire;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->description('All products in the system')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success'),

            Stat::make('Product Inventory', Product::sum('quantity'))
                ->description('Total items in stock')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Average Price', '$' . number_format(Product::avg('price'), 2))
                ->description('Average product price')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning'),
        ];
    }
}
