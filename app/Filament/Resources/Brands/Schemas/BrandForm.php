<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->minLength(2)
                    ->label('Brand Name')
                    ->placeholder('Enter brand name...')
                    ->helperText('Enter a unique brand name (2-255 characters)'),
                    
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->label('Slug')
                    ->placeholder('brand-slug')
                    ->helperText('URL-friendly version of the brand name'),
                    
                TextInput::make('website')
                    ->url()
                    ->maxLength(255)
                    ->label('Website')
                    ->placeholder('https://example.com')
                    ->helperText('Enter the brand website URL (optional)'),
                    
                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->placeholder('Start typing to search...')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} ({$record->email})")
                    ->searchable(['name', 'email'])
                    ->helperText('Search by user name or email'),
                    
                RichEditor::make('description')
                    ->label('Description')
                    ->columnSpanFull()
                    ->extraInputAttributes(['style' => 'min-height: 400px; width: 100%;'])
                    ->placeholder('Enter a detailed description of the brand...')
                    ->helperText('Optional brand description with rich text formatting')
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
                    ]),
            ]);
    }
}
