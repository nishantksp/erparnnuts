<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubCategory extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'status',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Relationship: SubCategory belongs to Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
