<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Pages;
use App\Models\Order;
use Filament\Forms\Components\{TextInput, Textarea, Select, Toggle, FileUpload, Repeater};
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\{Section, Grid};
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\{TextColumn, BadgeColumn};
use Filament\Forms;
use Filament\Tables;
use Filament\Actions\{EditAction, DeleteAction, ForceDeleteAction, RestoreAction, ViewAction, BulkActionGroup, DeleteBulkAction, ForceDeleteBulkAction, RestoreBulkAction};
use BackedEnum;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;

// use Filament\Schemas\Components\Section;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrderInfolist::configure($schema);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'processing',
                        'info' => 'shipped',
                        'success' => 'delivered',
                        'danger' => 'cancelled',
                    ]),
                TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items'),
                TextColumn::make('deleted_at')
                    ->dateTime('d-m-Y H:i')
                    ->label('Deleted At')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('Not deleted'),
            ])
            ->filters([
                \Filament\Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                ViewAction::make()
                    ->icon('heroicon-o-eye'),
                EditAction::make()
                    ->icon('heroicon-o-pencil-square'),
                DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->requiresConfirmation()
                    ->modalHeading('Delete Order')
                    ->modalDescription('Are you sure you want to delete this order? This action can be undone.')
                    ->modalSubmitActionLabel('Yes, delete it')
                    ->successNotificationTitle('Order deleted successfully'),
                ForceDeleteAction::make()
                    ->icon('heroicon-o-x-mark')
                    ->requiresConfirmation()
                    ->modalHeading('Permanently Delete Order')
                    ->modalDescription('Are you sure you want to permanently delete this order? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, permanently delete')
                    ->successNotificationTitle('Order permanently deleted'),
                RestoreAction::make()
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->successNotificationTitle('Order restored successfully'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->modalHeading('Delete Selected Orders')
                        ->modalDescription('Are you sure you want to delete the selected orders? This action can be undone.')
                        ->modalSubmitActionLabel('Yes, delete them')
                        ->successNotificationTitle('Selected orders deleted successfully'),
                    ForceDeleteBulkAction::make()
                        ->icon('heroicon-o-x-mark')
                        ->requiresConfirmation()
                        ->modalHeading('Permanently Delete Selected Orders')
                        ->modalDescription('Are you sure you want to permanently delete the selected orders? This action cannot be undone.')
                        ->modalSubmitActionLabel('Yes, permanently delete them')
                        ->successNotificationTitle('Selected orders permanently deleted'),
                    RestoreBulkAction::make()
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->successNotificationTitle('Selected orders restored successfully'),
                ]),
            ])
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(10);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([
            \Illuminate\Database\Eloquent\SoftDeletingScope::class,
        ]);
    }
}
