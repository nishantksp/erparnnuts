<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Category extends Model implements HasMedia
{
   use HasFactory, InteractsWithMedia;
    protected $table = 'categories';
public const IMAGE = 'category_image';
    // 🔹 IMPORTANT: new fields add here
    protected $fillable = [
        'name',
        'sub_category',
        
        
    ];

    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'sub_category' => 'string',
        
    ];
    public function subCategories()
{
    return $this->hasMany(SubCategory::class);
}

public function brands()
    {
        return $this->hasMany(Brand::class);
    }
    // 🔹 Validation rules
    public static $rules = [
        'name' => 'required|unique:categories,name',
        // optional:
        // 'sub_category' => 'nullable|string|max:191',
        // 'brand' => 'nullable|string|max:191',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
     public function registerMediaCollections(): void
    {
        $this->addMediaCollection('category_image')
            ->singleFile(); // ek hi image
    }
}
