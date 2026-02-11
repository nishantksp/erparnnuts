<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\ClientProduct;

class CategorySubCategory extends Page
{
    protected static string $view = 'filament.client.pages.category-subcategory';
    protected static ?string $slug = 'category/{category}/sub-category';
    protected static bool $shouldRegisterNavigation = false;

    public int $category;

    public function mount($category)
    {
        $this->category = (int) $category;
    }

   public function getSubCategories()
    {
        return $this->category->subCategories()
            ->orderBy('name')
            ->get();
    }
}
