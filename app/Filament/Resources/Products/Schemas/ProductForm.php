<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Product Details Section
                Section::make('Product Details')
                    ->description('Basic information about your product')
                    ->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, $set) => $set('slug', str()->slug($state)))
                            ->placeholder('Enter product name...')
                            ->helperText('Enter a descriptive name for your product'),
                        
                        TextInput::make('slug')
                            ->label('Slug')
                            ->disabled()
                            ->placeholder('product-slug')
                            ->helperText('Auto-generated from product name'),
                        
                        RichEditor::make('description')
                            ->label('Description')
                            ->columnSpanFull()
                            ->placeholder('Enter a detailed description of your product...')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'blockquote',
                                'codeBlock',
                            ])
                            ->extraInputAttributes(['style' => 'min-height: 200px; width: 100%;']),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Images Section
                Section::make('Images')
                    ->description('Upload product images')
                    ->schema([
                        FileUpload::make('images')
                            ->label('Product Images')
                            ->image()
                            ->directory('products')
                            ->placeholder('Drag & Drop your files or Browse')
                            ->helperText('Upload up to 5 product images (JPG, PNG, GIF)')
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->collapsible(),

                // Pricing Section
                Section::make('Pricing')
                    ->description('Set your product pricing')
                    ->schema([
                        TextInput::make('price')
                            ->label('Price')
                            ->required()
                            ->numeric()
                            ->step(0.01)
                            ->prefix('$')
                            ->placeholder('0.00')
                            ->helperText('The selling price of your product'),
                        
                        TextInput::make('compare_at_price')
                            ->label('Compare at Price')
                            ->numeric()
                            ->step(0.01)
                            ->prefix('$')
                            ->placeholder('0.00')
                            ->helperText('Original price for comparison (optional)'),
                        
                        TextInput::make('cost_per_item')
                            ->label('Cost per Item')
                            ->numeric()
                            ->step(0.01)
                            ->prefix('$')
                            ->placeholder('0.00')
                            ->helperText('Cost per item (customers won\'t see this)'),
                    ])
                    ->columns(3)
                    ->collapsible(),

                // Inventory Section
                Section::make('Inventory')
                    ->description('Manage your product inventory')
                    ->schema([
                        TextInput::make('sku')
                            ->label('SKU (Stock Keeping Unit)')
                            ->placeholder('Enter SKU...')
                            ->helperText('Unique identifier for this product'),
                        
                        TextInput::make('barcode')
                            ->label('Barcode (ISBN, UPC, GTIN, etc.)')
                            ->placeholder('Enter barcode...')
                            ->helperText('Product barcode for scanning'),
                        
                        TextInput::make('quantity')
                            ->label('Quantity')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->placeholder('0')
                            ->helperText('Available stock quantity'),
                        
                        TextInput::make('security_stock')
                            ->label('Security Stock')
                            ->numeric()
                            ->default(0)
                            ->placeholder('0')
                            ->helperText('The safety stock is the limit stock for your products which alerts you if the product stock will soon be out of stock.'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Status Section
                Section::make('Status')
                    ->description('Control product visibility and availability')
                    ->schema([
                        Toggle::make('is_visible')
                            ->label('Visibility')
                            ->helperText('This product will be hidden from all sales channels.')
                            ->default(true),
                        
                        Toggle::make('is_available')
                            ->label('Availability')
                            ->helperText('Product is available for purchase')
                            ->default(true),
                        
                        DatePicker::make('published_at')
                            ->label('Publishing Date')
                            ->placeholder('Select date...')
                            ->helperText('When this product should be published'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Shipping Section
                Section::make('Shipping')
                    ->description('Configure shipping options')
                    ->schema([
                        Toggle::make('can_be_returned')
                            ->label('This product can be returned')
                            ->helperText('Allow customers to return this product'),
                        
                        Toggle::make('shipping_required')
                            ->label('This product will be shipped')
                            ->helperText('This product requires shipping'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Associations Section
                Section::make('Associations')
                    ->description('Link your product to brands and categories')
                    ->schema([
                        Select::make('brand_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->placeholder('Select an option')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record ? "{$record->name} ({$record->website})" : 'Unknown Brand')
                            ->searchable(['name', 'website'])
                            ->helperText('Search by brand name or website (optional)'),
                        
                        Select::make('category_id')
                            ->label('Categories')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Select an option')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record ? "{$record->name}" : 'Unknown Category')
                            ->searchable(['name', 'description'])
                            ->helperText('Search by category name or description'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
