<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Model;


use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ClientProduct extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    protected $table = 'products';
    public $timestamps = false;
    
    protected $guarded = [];

//   public const IMAGE = 'product';
   


    // Read-only (mass assignment allowed but saving blocked)
    // protected $guarded = [];

    /**
     * 🔒 Prevent any write operation from Client panel
     */
     
    protected static function booted()
    {
        static::saving(fn () => false);
        static::updating(fn () => false);
        static::deleting(fn () => false);
        static::creating(fn () => false);
    }

    /* =======================
     | RELATIONSHIPS
     ======================= */

    // Category
    public function registerMediaCollections(): void
{
    $this->addMediaCollection('product')->singleFile();
}

 public function product()
    {
        return $this->hasOne(
            Product::class,
            'id', // products.id
            'id'  // same id
        );
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Sub Category
   // Sub Category (NEW & CORRECT)
public function subCategory()
{
    return $this->belongsTo(\App\Models\SubCategory::class, 'sub_category_id');
}


    // Brand
   // Brand (FINAL)
public function brand()
{
    return $this->belongsTo(\App\Models\Brand::class, 'brand_id', 'id');
}


    // Product Packings (250g / 500g / 1kg etc.)
    public function getPackingLabelAttribute(): string
    {
        return $this->packing_kg
            ? $this->packing_kg . ' Kg'
            : 'N/A';
    }

    /* =======================
     | HELPERS (OPTIONAL)
     ======================= */

    // Default price (fallback)
    public function getDefaultPriceAttribute()
    {
        return $this->packings->first()?->price ?? $this->unit_price;
    }
   

public function getPriceDiffAttribute(): float
{
    if (!$this->last_price) {
        return 0;
    }

    return $this->unit_price - $this->last_price;
}

public function getPriceStatusIconAttribute(): string
{
    if ($this->price_diff > 0) {
        return '▲';
    }

    if ($this->price_diff < 0) {
        return '▼';
    }

    return '';
}

public function getPriceStatusColorAttribute(): string
{
    if ($this->price_diff > 0) {
        return 'success'; // green
    }

    if ($this->price_diff < 0) {
        return 'danger'; // red
    }

    return 'gray';
}

}
