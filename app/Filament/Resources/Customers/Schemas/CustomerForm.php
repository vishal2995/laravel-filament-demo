<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Illuminate\Validation\Rule;
use Filament\Schemas\Schema;
class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema
            ->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            
            TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255)
                ->rule(fn ($record) => Rule::unique('customers', 'email')
                    ->ignore($record?->id)
                    ->whereNull('deleted_at')
                ),
            
            TextInput::make('phone')
                ->tel()
                ->maxLength(20)
                ->rule(fn ($record) => Rule::unique('customers', 'phone')
                    ->ignore($record?->id)
                    ->whereNull('deleted_at')
                ),
        ]);
    }
}
