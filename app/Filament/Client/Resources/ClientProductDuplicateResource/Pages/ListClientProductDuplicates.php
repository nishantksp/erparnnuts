<?php

namespace App\Filament\Client\Resources\ClientProductDuplicateResource\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Client\Resources\ClientProductDuplicateResource;
use Illuminate\Contracts\View\View;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Quote;
use Illuminate\Support\Facades\DB;
class ListClientProductDuplicates extends ListRecords
{
    protected static string $resource = ClientProductDuplicateResource::class;
public array $quantities = [];
public array $addedToCart = [];

    // public function getFooter(): ?View
    // {
    //     return view('filament.client.pages.price-list-duplicate-refresh');
    // }

    protected function getHeaderActions(): array
    {
        return [];
    }
public function checkoutFromTable(int $clientProductId, int $qty)
{
    if ($qty <= 0) {
        Notification::make()
            ->warning()
            ->title('Please select quantity')
            ->send();
        return;
    }

    $cartItem = Cart::where('user_id', auth()->id())
        ->where('product_id', $clientProductId)
        ->first();

    if ($cartItem) {
        $cartItem->increment('quantity', $qty);
    } else {
        Cart::create([
            'user_id'    => auth()->id(),
            'product_id' => $clientProductId,
            'quantity'   => $qty,
        ]);
    }

    // ✅ redirect to cart (checkout page)
    return redirect()->route('filament.client.pages.my-cart');
}

public function notifySelectQuantity(): void
{
    Notification::make()
        ->warning()
        ->title('Please select quantity')
        ->send();
}

public function incrementQty(int $rowId): void
{
    $this->quantities[$rowId] = ($this->quantities[$rowId] ?? 1) + 1;

    // 🔥 force re-render
    $this->dispatch('$refresh');
}

/* - button */
public function decrementQty(int $rowId): void
{
    $current = $this->quantities[$rowId] ?? 1;
    $this->quantities[$rowId] = max(1, $current - 1);

    // 🔥 force re-render
    $this->dispatch('$refresh');
}





public function addToCartFromTable(int $clientProductId, int $qty)
{
    $qty = max(1, $qty);
    $userId = auth()->id();

    $cartItem = Cart::where('user_id', $userId)
        ->where('product_id', $clientProductId)
        ->first();

    if ($cartItem) {
        $cartItem->increment('quantity', $qty);
    } else {
        Cart::create([
            'user_id'    => $userId,
            'product_id' => $clientProductId,
            'quantity'   => $qty,
        ]);
    }

    // 🔥 mark as added
    $this->addedToCart[$clientProductId] = true;

    Notification::make()
        ->success()
        ->title('Added to cart')
        ->send();

    // ❌ NO redirect
}
//       order create 
// public function orderSingleProduct(int $clientProductId, int $qty)
// {
//     DB::beginTransaction();

//     try {
//         $clientProduct = \App\Models\ClientProduct::with('product')
//             ->findOrFail($clientProductId);

//         $product = $clientProduct->product;

//         if (! $product) {
//             throw new \Exception('Product not found');
//         }

//         $quantity = max(1, $qty); // 🔥 selected quantity
//         $price    = $clientProduct->unit_price;
//         $total    = $price * $quantity;

//         $quote = Quote::create([
//             'client_id'    => auth()->user()->client->id,
//             'quote_id'     => Quote::generateUniqueQuoteId(),
//             'quote_date'   => now()->format('Y-m-d'),
//             'due_date'     => now()->addDay()->format('Y-m-d'),
//             'status'       => Quote::PENDING,
//             'sub_total'    => $total,
//             'final_amount' => $total,
//         ]);

//         $quote->quoteItems()->create([
//             'product_id'   => $product->id,
//             'product_name' => $product->name,
//             'quantity'     => $quantity,   // ✅ EXACT qty
//             'price'        => $price,
//             'total'        => $total,
//         ]);

//         DB::commit();

//         Notification::make()
//             ->success()
//             ->title('Order created successfully')
//             ->send();

//         return redirect()->route('filament.client.resources.quotes.index');

//     } catch (\Exception $e) {
//         DB::rollBack();

//         Notification::make()
//             ->danger()
//             ->title($e->getMessage())
//             ->send();
//     }
// }








}
