<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\Brand;

class BrandSelect extends Page
{
    protected static string $view = 'filament.client.pages.brand-select';
    protected static ?string $slug = 'brands/{category}/{sub}';
    protected static bool $shouldRegisterNavigation = false;

    public int $category;
    public string $sub;

    public function mount($category, $sub)
    {
        $this->category = (int) $category;
        $this->sub = $sub;
    }

    public function getBrands()
    {
        return Brand::whereIn('id', function ($q) {
            $q->select('brand_id')
              ->from('products')
              ->where('category_id', $this->category)
              ->where('sub_category', $this->sub);
        })->orderBy('name')->get();
    }
}
