<?php

namespace App\Filament\Resources\ProductsResource\Pages;

use App\Filament\Resources\ProductsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\ProductResource\Widgets\ProductStats;
use App\Models\Products;
use Filament\Resources\Components\Tab; 

class ListProducts extends ListRecords
{
    protected static string $resource = ProductsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

      protected function getHeaderWidgets(): array {
        return [
            ProductStats::class
        ];
    }

    
    public function getTabs(): array {
       return [
         null => Tab::make('All'),
         'smartphones' => Tab::make()->query(fn ($query) => $query ->where('name','categories.name')),
         'laptops' => Tab::make()->query(fn ($query) => $query ->where('name', 'categories.name'))
         
       ];
    }
}
