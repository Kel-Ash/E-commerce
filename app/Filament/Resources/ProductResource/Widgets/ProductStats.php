<?php

namespace App\Filament\Resources\ProductResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Products;
use Illuminate\support\Number;

class ProductStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Smartphones', Products::query()->where('name', 'categories')->count()),
            Stat::make('Laptops', Products::query()->where('name', 'categories')->count()),

        ];
    }

}
