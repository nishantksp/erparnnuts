<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\ClientProduct;

class FilteredProducts extends Page
{
    protected static string $view = 'filament.client.pages.filtered-products';
    protected static ?string $slug = 'products/{category}/{sub}/{brand}';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $title = 'Brand Products';

    public int $category;
    public int $sub;
    public int $brand;

    public function mount($category, $sub, $brand): void
    {
        $this->category = (int) $category;
        $this->sub      = (int) $sub;
        $this->brand    = (int) $brand;
    }

    public function getProducts()
    {
        return ClientProduct::with(['media', 'category', 'brand'])
            ->where('category_id', $this->category)
            ->where('sub_category_id', $this->sub)
            ->where('brand_id', $this->brand)
            ->orderBy('name')
            ->get();
    }
}
