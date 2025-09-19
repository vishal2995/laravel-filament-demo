<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandResource;
use App\Models\Brand;
use Filament\Resources\Pages\CreateRecord;

class CreateBrand extends CreateRecord
{
    protected static string $resource = BrandResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }

    protected function getValidationRules(): array
    {
        return Brand::rules();
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Brand created successfully!';
    }

    protected function getCreatedNotificationBody(): ?string
    {
        return 'You have successfully added a new brand to your list.';
    }
}
