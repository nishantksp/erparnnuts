<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * Table name
     */
    protected $table = 'order_items';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'price',
        'qty',
        'total',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'qty'   => 'integer',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    /**
     * OrderItem → Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * OrderItem → Product
     * (ClientProduct / Product table)
     */
    public function product()
    {
        return $this->belongsTo(ClientProduct::class, 'product_id');
        // Agar admin Product model use karna ho:
        // return $this->belongsTo(Product::class, 'product_id');
    }

    /* =======================
     | MODEL EVENTS
     ======================= */

    /**
     * Auto-calculate total if not provided
     */
    protected static function booted()
    {
        static::creating(function (self $item) {
            if (empty($item->total)) {
                $item->total = $item->price * $item->qty;
            }
        });

        static::updating(function (self $item) {
            $item->total = $item->price * $item->qty;
        });
    }
}
