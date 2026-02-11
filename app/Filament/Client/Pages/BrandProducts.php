<?php
namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\Brand;

class BrandProducts extends Page
{
    protected static string $view = 'filament.client.pages.brand-products';
    protected static ?string $slug = 'brand/{brand}/products';
    protected static bool $shouldRegisterNavigation = false;

    public Brand $brand;

    public function mount(Brand $brand)
    {
        $this->brand = $brand;
    }

    public function getProducts()
    {
        return $this->brand->products()->active()->get();
    }
}
