<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('slug'),
                TextEntry::make('user.name')
                    ->label('User')
                    ->placeholder('No user assigned'),
                TextEntry::make('description')
                    ->label('Description')
                    ->html(false)
                    ->formatStateUsing(fn (string $state): string => strip_tags($state)),
            ]);
    }
}
