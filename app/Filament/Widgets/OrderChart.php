<?php

namespace App\Filament\Widgets;

use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use App\Models\Order;
use App\Models\Customer;
class OrderChart extends ApexChartWidget
{
    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'orderChart';

    /**
     * Widget Title
     *
     * @var string|null
     */
    protected static ?string $heading = 'Orders & Customers per Month';

    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     *
     * @return array
     */
    protected function getOptions(): array
    {
        $orders = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $months = array_keys($orders);

        // Total customers per month
        $customers = [];
        foreach ($months as $month) {
            $customers[] = Customer::where('created_at', '<=', $month . '-31')->count();
        }

        return [
            'chart' => [
                'height' => 350,
                'type' => 'line',
            ],
            'series' => [
                [
                    'name' => 'Orders',
                    'type' => 'column',
                    'data' => array_values($orders),
                ],
                [
                    'name' => 'Customers',
                    'type' => 'line',
                    'data' => $customers,
                ],
            ],
            'xaxis' => [
                'categories' => $months,
            ],
            'colors' => ['#3b82f6', '#10b981'],
            'stroke' => [
                'width' => [0, 4],
            ],
            'tooltip' => [
                'shared' => true,
                'intersect' => false,
            ],
        ];
    
    }
}
