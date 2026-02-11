<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    /* =======================
     | RELATIONS
     ======================= */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(ClientProduct::class, 'product_id');
    }

    /* =======================
     | SCOPES
     ======================= */

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /* =======================
     | HELPERS
     ======================= */

    public static function add(int $userId, int $productId, int $qty = 1): self
    {
        return static::updateOrCreate(
            [
                'user_id'    => $userId,
                'product_id' => $productId,
            ],
            [
                'quantity' => \DB::raw('quantity + ' . $qty),
            ]
        );
    }

    public static function updateQty(int $userId, int $productId, int $qty): void
    {
        static::where('user_id', $userId)
            ->where('product_id', $productId)
            ->update(['quantity' => $qty]);
    }

    public static function removeItem(int $userId, int $productId): void
    {
        static::where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();
    }

    public static function clear(int $userId): void
    {
        static::where('user_id', $userId)->delete();
    }

    public static function totalAmount(int $userId): float
    {
        return static::with('product')
            ->forUser($userId)
            ->get()
            ->sum(fn ($item) => $item->product->unit_price * $item->quantity);
    }

    public static function totalQty(int $userId): int
    {
        return static::where('user_id', $userId)->sum('quantity');
    }
}
