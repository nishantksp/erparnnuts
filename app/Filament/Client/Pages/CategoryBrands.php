<?php
namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\Category;

class CategoryBrands extends Page
{
    protected static string $view = 'filament.client.pages.category-brands';
    protected static ?string $slug = 'category/{category}/brands';
    protected static bool $shouldRegisterNavigation = false;

    public Category $category;

    public function mount(Category $category)
    {
        $this->category = $category;
    }

    public function getBrands()
    {
        return $this->category->brands()->active()->get();
    }
}
