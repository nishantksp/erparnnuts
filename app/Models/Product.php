<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Brand;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use HasFactory, Notifiable, InteractsWithMedia;

    protected $table = 'products';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'code',
        'category_id',

        // 🔹 Newly added fields
        'sub_category_id',
        'brand_id',
        'packing_kg',
        'last_price',
        'price_status',

        // existing
        'unit_price',
        'description',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'code' => 'string',
        'category_id' => 'integer',
        'unit_price' => 'float',
        'last_price' => 'float',
        'packing_kg' => 'float',
        'description' => 'string',
    ];

    /**
     * Media collection name
     */
    const IMAGE = 'product';

    protected $appends = ['product_image'];

    /**
     * Validation rules
     */
    public static $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|alpha_num|min:3|max:6|unique:products,code',
        'category_id' => 'required|integer',
        'unit_price' => 'required|numeric',
        // optional new fields
        'sub_category' => 'nullable|string|max:191',
        'brand' => 'nullable|string|max:191',
        'packing_kg' => 'nullable|numeric',
        'last_price' => 'nullable|numeric',
        'price_status' => 'nullable|in:up,down',
    ];

    /**
     * Custom validation messages
     */
    public static $messages = [
        'code.required' => 'The product code field is required.',
        'code.unique' => 'The product code has already been taken.',
        'code.alpha_num' => 'The product code must be alphanumeric.',
        'code.min' => 'The product code must be at least 3 characters.',
        'code.max' => 'The product code must not exceed 6 characters.',
    ];

    /**
     * Product Image accessor
     */
    public function getProductImageAttribute(): string
    {
        /** @var Media|null $media */
        $media = $this->getMedia(self::IMAGE)->first();

        if ($media) {
            return $media->getFullUrl();
        }

        return asset('images/default-product.jpg');
    }

    /**
     * Category relation
     */
   public function category()
    {
        return $this->belongsTo(Category::class);
    }
     public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }
  public function brand()
{
    return $this->belongsTo(Brand::class, 'brand_id');
}

}
