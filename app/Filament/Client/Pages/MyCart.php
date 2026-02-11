<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Quote;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;

class MyCart extends Page
{
    protected static string $view = 'filament.client.pages.my-cart';
      protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
      protected static ?int $navigationSort = 3;

public $selectedProductId = null; // BUY ke liye



    public $items;
public static function shouldRegisterNavigation(): bool
{
    return filament()->getCurrentPanel()?->getId() === 'client';
}
    public function mount(): void
    {
        $this->items = Cart::with([
            'product',
            'product.category',
            'product.brand',
        ])
        ->where('user_id', auth()->id())
        ->get();
    }

    public function remove(int $cartId): void
    {
        Cart::where('id', $cartId)->delete();
        $this->mount(); // refresh
    }
   public function createQuote(int $productId)
{
    DB::beginTransaction();

    try {
        $product = Product::findOrFail($productId);

        // 🔥 Cart se us product ka data lo
        $cartItems = Cart::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->get();

        // agar cart me nahi hai → default qty = 1
        $quantity = $cartItems->isNotEmpty()
            ? $cartItems->sum(fn ($item) => $item->quantity ?? 1)
            : 1;

        $price = $product->unit_price;
        $total = $quantity * $price;

        $quote = Quote::create([
            'client_id'    => auth()->user()->client->id,
            'quote_id'     => Quote::generateUniqueQuoteId(),
            'quote_date'   => now()->format('Y-m-d'),
            'due_date'     => now()->addDay()->format('Y-m-d'),
            'status'       => Quote::PENDING,
            'sub_total'    => $total,
            'final_amount' => $total,
        ]);

        $quote->quoteItems()->create([
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'quantity'     => $quantity,   // ✅ correct qty
            'price'        => $price,
            'total'        => $total,       // ✅ qty × price
        ]);

        // 🔥 Cart se product remove
        Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->delete();

        DB::commit();

        Notification::make()
            ->success()
            ->title('Order created successfully')
            ->send();

        return redirect()->route('filament.client.resources.quotes.index');

    } catch (\Exception $e) {
        DB::rollBack();

        Notification::make()
            ->danger()
            ->title($e->getMessage())
            ->send();
    }
}

public function placeOrder()
{
    if ($this->items->isEmpty()) {
        Notification::make()->warning()->title('Cart is empty')->send();
        return;
    }

    DB::beginTransaction();

    try {
        $subTotal = 0;

        $quote = Quote::create([
            'client_id'  => auth()->user()->client->id,
            'quote_id'   => Quote::generateUniqueQuoteId(),
            'quote_date' => now()->format('Y-m-d'),
            'due_date'   => now()->addDay()->format('Y-m-d'),
            'status'     => Quote::PENDING,
        ]);

        foreach ($this->items as $item) {
            $qty   = $item->quantity ?? 1;
            $price = $item->price ?? $item->product->unit_price ?? 0;

            $total = $qty * $price;
            $subTotal += $total;

            $quote->quoteItems()->create([
                'product_id'   => $item->product_id,
                'product_name' => $item->product->name,
                'quantity'     => $qty,
                'price'        => $price,
                'total'        => $total,
            ]);
        }

        $quote->update([
            'sub_total'    => $subTotal,
            'final_amount' => $subTotal,
        ]);

        Cart::where('user_id', auth()->id())->delete();
        $this->items = collect();

        DB::commit();

        Notification::make()->success()->title('Order placed successfully')->send();

        return redirect()->route('filament.client.resources.quotes.index');

    } catch (\Exception $e) {
        DB::rollBack();
        Notification::make()->danger()->title($e->getMessage())->send();
    }
}


}

