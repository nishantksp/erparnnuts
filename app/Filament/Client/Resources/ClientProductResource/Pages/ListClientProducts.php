<?php

namespace App\Filament\Client\Resources\ClientProductResource\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Client\Resources\ClientProductResource;

class ListClientProducts extends ListRecords
{
    protected static string $resource = ClientProductResource::class;
    
public function getFooter(): ?\Illuminate\Contracts\View\View
{
    return view('filament.client.pages.price-list-refresh');
}

    protected function getHeaderActions(): array
    {
        return [];
    }
     public function qtyPlus(int $productId): void
    {
        $key = "qty_{$productId}";
        $qty = session($key, 1);

        session([$key => $qty + 1]);
    }

    public function qtyMinus(int $productId): void
    {
        $key = "qty_{$productId}";
        $qty = session($key, 1);

        if ($qty > 1) {
            session([$key => $qty - 1]);
        }
    }
}
