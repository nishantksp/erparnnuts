<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\Category;
use App\Models\ClientProduct;

class CategoryProducts extends Page
{
    protected static string $view = 'filament.client.pages.category-products';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Products';

    // 👇 Filament route slug
    protected static ?string $slug = 'category/{category}';

    public Category $category;

    public function mount(Category $category): void
    {
        $this->category = $category;
    }

    public function getProducts()
    {
        return ClientProduct::with(['category', 'brand'])
            ->where('category_id', $this->category->id)
            ->orderBy('name')
            ->get();
    }
}
