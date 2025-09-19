<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('images')
                    ->label('Images')
                    ->getStateUsing(function ($record) {
                        $images = $record->images;
                        if (is_array($images) && !empty($images)) {
                            return $images; // Return all images for the infolist
                        }
                        return [];
                    })
                    ->defaultImageUrl(url('images/default-avatar.svg')),
                TextEntry::make('name'),
                TextEntry::make('slug'),
                TextEntry::make('price')
                    ->money(),
                TextEntry::make('compare_at_price')
                    ->numeric(),
                TextEntry::make('cost_per_item')
                    ->numeric(),
                TextEntry::make('sku')
                    ->label('SKU'),
                TextEntry::make('barcode'),
                TextEntry::make('quantity')
                    ->numeric(),
                TextEntry::make('security_stock')
                    ->numeric(),
                IconEntry::make('is_visible')
                    ->boolean(),
                IconEntry::make('is_available')
                    ->boolean(),
                IconEntry::make('can_be_returned')
                    ->boolean(),
                IconEntry::make('shipping_required')
                    ->boolean(),
                TextEntry::make('brand.name'),
                TextEntry::make('category.name'),
                TextEntry::make('user.name')
                    ->label('Created By'),
            ]);
    }
}
