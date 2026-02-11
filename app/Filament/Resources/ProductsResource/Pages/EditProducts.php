<?php

namespace App\Filament\Resources\ProductsResource\Pages;

use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\ProductsResource;

class EditProducts extends EditRecord
{
    protected static string $resource = ProductsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label(__('messages.common.back'))
                ->url(static::getResource()::getUrl('index')),
        ];
    }
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $product = $this->record; // current product being edited

        if ($product->unit_price != $data['unit_price']) {
            $data['last_price'] = $product->unit_price; // old price
        }

        return $data;
    }
    protected function getSavedNotificationTitle(): ?string
    {
        return __('messages.flash.product_updated_successfully');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
