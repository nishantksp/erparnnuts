<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    /**
     * Table name (optional, but clear)
     */
    protected $table = 'orders';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    /**
     * Order → Items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * Order → User (Client)
     * (optional, agar auth use ho raha ho)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* =======================
     | HELPERS / ACCESSORS
     ======================= */

    /**
     * Human readable status
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'processing'       => 'Processing',
            'delivery_pending' => 'Delivery Pending',
            'delivered'        => 'Delivered',
            default            => ucfirst($this->status),
        };
    }

    /**
     * Status color (Filament / UI use)
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'processing'       => 'warning',
            'delivery_pending' => 'info',
            'delivered'        => 'success',
            default            => 'gray',
        };
    }

    /**
     * Total quantity of items in order
     */
    public function getTotalQtyAttribute(): int
    {
        return $this->items->sum('qty');
    }
}
