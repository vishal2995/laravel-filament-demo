<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('order_number'),
                TextEntry::make('customer.name')
                    ->label('Customer'),
                TextEntry::make('status'),
                TextEntry::make('currency'),
                TextEntry::make('country'),
                TextEntry::make('street_address'),
                TextEntry::make('city'),
                TextEntry::make('state_province'),
                TextEntry::make('zip_postal'),
                TextEntry::make('subtotal')
                    ->money(),
                TextEntry::make('total')
                    ->money(),
                TextEntry::make('notes'),
            ]);
    }
}
