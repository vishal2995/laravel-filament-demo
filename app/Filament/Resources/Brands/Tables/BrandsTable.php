<?php

namespace App\Filament\Resources\Brands\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('website')
                    ->searchable(),
                TextColumn::make('user.name')->label('User Name')->searchable()->sortable()->toggleable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->icon('heroicon-o-eye'),
                EditAction::make()
                    ->icon('heroicon-o-pencil-square'),
                DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->requiresConfirmation()
                    ->modalHeading('Delete Brand')
                    ->modalDescription('Are you sure you want to delete this brand? This action can be undone.')
                    ->modalSubmitActionLabel('Yes, delete it')
                    ->successNotificationTitle('Brand deleted successfully'),
                ForceDeleteAction::make()
                    ->icon('heroicon-o-x-mark')
                    ->requiresConfirmation()
                    ->modalHeading('Permanently Delete Brand')
                    ->modalDescription('Are you sure you want to permanently delete this brand? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, permanently delete')
                    ->successNotificationTitle('Brand permanently deleted'),
                RestoreAction::make()
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->successNotificationTitle('Brand restored successfully'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->modalHeading('Delete Selected Brands')
                        ->modalDescription('Are you sure you want to delete the selected brands? This action can be undone.')
                        ->modalSubmitActionLabel('Yes, delete them')
                        ->successNotificationTitle('Selected brands deleted successfully'),
                    ForceDeleteBulkAction::make()
                        ->icon('heroicon-o-x-mark')
                        ->requiresConfirmation()
                        ->modalHeading('Permanently Delete Selected Brands')
                        ->modalDescription('Are you sure you want to permanently delete the selected brands? This action cannot be undone.')
                        ->modalSubmitActionLabel('Yes, permanently delete them')
                        ->successNotificationTitle('Selected brands permanently deleted'),
                    RestoreBulkAction::make()
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->successNotificationTitle('Selected brands restored successfully'),
                ]),
            ]);
    }
}
