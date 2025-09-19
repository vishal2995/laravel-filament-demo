<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;
use App\Models\Order;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
               
                    // First Section - Order Information
                    Section::make('Order Information')
                        ->description('Basic order details and customer information')
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('order_number')
                                    ->required()
                                    ->unique(Order::class, 'order_number')
                                    ->default('ORD-' . strtoupper(uniqid())),
                                Select::make('customer_id')
                                    ->relationship('customer', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->label('Customer')
                                    ->placeholder('Start typing to search...')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} ({$record->email})")
                                    ->searchable(['name', 'email', 'phone'])
                                    ->helperText('Search by name, email, or phone to find the customer'),
                                Select::make('status')
                                    ->options(Order::getStatusOptions())
                                    ->required()
                                    ->default(Order::STATUS_PENDING),
                                Select::make('currency')
                                    ->options(Order::getCurrencyOptions())
                                    ->required()
                                    ->default(Order::CURRENCY_USD),
                            ]),
                        ])
                        ->columns(1),
                    // Second Section - Shipping Address
                    Section::make('Shipping Address')
                        ->description('Customer shipping address and notes')
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('country')
                                    ->required(),
                                TextInput::make('street_address')
                                    ->required(),
                                TextInput::make('city')
                                    ->required(),
                                TextInput::make('state_province')
                                    ->required(),
                                TextInput::make('zip_postal')
                                    ->required(),
                            ]),
                            Textarea::make('notes')
                                ->rows(3)
                                ->placeholder('Additional notes for this order...'),
                        ])
                        ->columns(1),
                    // Third Section - Order Items
                    Section::make('Order Items')
                        ->description('Add products and quantities to the order')
                        ->schema([
                            Repeater::make('items')
                                ->relationship('items')
                                ->schema([
                                    Grid::make(3)->schema([
                                        Select::make('product_id')
                                            ->relationship('product', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->label('Product')
                                            ->placeholder('Start typing to search...')
                                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} - $" . number_format($record->price, 2))
                                            ->searchable(['name', 'description'])
                                            ->helperText('Search by product name or description')
                                            ->reactive()
                                            ->afterStateUpdated(function ($state, $set, $get) {
                                                if ($state) {
                                                    $product = \App\Models\Product::find($state);
                                                    if ($product) {
                                                        $set('unit_price', $product->price);
                                                    }
                                                }
                                            }),
                                        TextInput::make('quantity')
                                            ->numeric()
                                            ->required()
                                            ->minValue(1)
                                            ->default(1)
                                            ->reactive()
                                            ->afterStateUpdated(function ($state, $set, $get) {
                                                $quantity = $state ?: 0;
                                                $unitPrice = $get('unit_price') ?: 0;
                                                $set('total_price', $quantity * $unitPrice);
                                            }),
                                        TextInput::make('unit_price')
                                            ->numeric()
                                            ->required()
                                            ->minValue(0)
                                            ->prefix('$')
                                            ->reactive()
                                            ->afterStateUpdated(function ($state, $set, $get) {
                                                $quantity = $get('quantity') ?: 0;
                                                $unitPrice = $state ?: 0;
                                                $set('total_price', $quantity * $unitPrice);
                                            }),
                                    ]),
                                    TextInput::make('total_price')
                                        ->numeric()
                                        ->disabled()
                                        ->prefix('$')
                                        ->label('Total Price')
                                        ->helperText('Calculated automatically'),
                                ])
                                ->columns(1)
                                ->defaultItems(1)
                                ->addActionLabel('Add Item')
                                ->reorderable(false)
                                ->cloneable()
                                ->collapsible()
                                ->itemLabel(fn(array $state): ?string =>
                                    isset($state['product_id'])
                                        ? \App\Models\Product::find($state['product_id'])?->name
                                        : 'New Item'),
                         ])
                         ->columns(1),
            ]);
    }
}
