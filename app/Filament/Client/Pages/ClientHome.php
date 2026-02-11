<?php

namespace App\Filament\Client\Pages;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use App\Models\Category;
use App\Models\Brand;
use App\Models\SubCategory;

use App\Models\ClientProduct;

class ClientHome extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Home';
    protected static ?string $title = 'Categories';
    protected static ?string $slug = 'client-home';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.client.pages.client-home';
protected static bool $shouldRegisterNavigation = true;
   public ?int $selectedCategoryId = null;
// public ?string $selectedSubCategory = null;
public ?int $selectedSubCategoryId = null;
public ?int $selectedBrandId = null;

    public static function canAccess(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'client';
    }
    // protected static ?int $navigationSort = 1;


    public function getCategories()
    {
        return Category::all();
    }

//  public function selectCategory(int $categoryId)
// {
//     $this->selectedCategoryId = $categoryId;
//     $this->selectedSubCategoryId = null; // reset
// }
public function selectCategory(int $categoryId)
{
    $this->selectedCategoryId = $categoryId;
    $this->selectedBrandId = null;
    $this->selectedSubCategoryId = null;
}


public function selectBrand(int $brandId)
{
    $this->selectedBrandId = $brandId;
    $this->selectedSubCategoryId = null;
}


// public function selectSubCategory(int $subCategoryId)
// {
//     $this->selectedSubCategoryId = $subCategoryId;
// }


//     public function getSubCategories(int $categoryId)
// {
//     return SubCategory::where('category_id', $categoryId)
//         ->orderBy('name')
//         ->get();
// }
//     public function getBrands()
// {
//     if (! $this->selectedSubCategoryId) {
//         return collect();
//     }

//     return Brand::whereHas('products', function ($q) {
//         $q->where('sub_category_id', $this->selectedSubCategoryId);
//     })->get();
// }
public function getBrandsByCategory(int $categoryId)
{
    return Brand::whereIn('id', function ($q) use ($categoryId) {
        $q->select('brand_id')
          ->from('products')
          ->where('category_id', $categoryId);
    })
    ->orderBy('name')
    ->get();
}



public function getSubCategoriesByCategoryAndBrand(int $categoryId, int $brandId)
{
    return SubCategory::where('category_id', $categoryId)
        ->whereIn('id', function ($q) use ($categoryId, $brandId) {
            $q->select('sub_category_id')
              ->from('products')
              ->where('category_id', $categoryId)
              ->where('brand_id', $brandId)
              ->whereNotNull('sub_category_id');
        })
        ->orderBy('name')
        ->get();
}











}
