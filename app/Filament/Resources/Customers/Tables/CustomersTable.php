<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\Action;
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
use App\Models\Customer;
class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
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
                    ->modalHeading('Delete Customer')
                    ->modalDescription('Are you sure you want to delete this customer? This action can be undone.')
                    ->modalSubmitActionLabel('Yes, delete it')
                    ->successNotificationTitle('Customer deleted successfully'),
                ForceDeleteAction::make()
                    ->icon('heroicon-o-x-mark')
                    ->requiresConfirmation()
                    ->modalHeading('Permanently Delete Customer')
                    ->modalDescription('Are you sure you want to permanently delete this customer? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, permanently delete')
                    ->successNotificationTitle('Customer permanently deleted'),
                RestoreAction::make()
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->successNotificationTitle('Customer restored successfully'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->modalHeading('Delete Selected Customers')
                        ->modalDescription('Are you sure you want to delete the selected customers? This action can be undone.')
                        ->modalSubmitActionLabel('Yes, delete them')
                        ->successNotificationTitle('Selected customers deleted successfully'),
                    ForceDeleteBulkAction::make()
                        ->icon('heroicon-o-x-mark')
                        ->requiresConfirmation()
                        ->modalHeading('Permanently Delete Selected Customers')
                        ->modalDescription('Are you sure you want to permanently delete the selected customers? This action cannot be undone.')
                        ->modalSubmitActionLabel('Yes, permanently delete them')
                        ->successNotificationTitle('Selected customers permanently deleted'),
                    RestoreBulkAction::make()
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->successNotificationTitle('Selected customers restored successfully'),
                ]),
            ]);
    }
}
