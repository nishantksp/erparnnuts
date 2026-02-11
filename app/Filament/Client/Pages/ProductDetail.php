<?php

namespace App\Filament\Client\Pages;

use Filament\Pages\Page;
use App\Models\ClientProduct;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\Quote;
use App\Models\QuoteItem;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use App\Models\Client;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceItemTax;
// use App\Models\Template;
use App\Models\Brand;


class ProductDetail extends Page
{
    protected static string $view = 'filament.client.pages.product-detail';

protected static ?string $slug = 'product/{product}/{brand}';

public int $brand;

    protected static bool $shouldRegisterNavigation = false;

    public ClientProduct $product;
    public int $quantity = 1;
public bool $addedToCart = false;

public function getBrandProperty()
{
    return Brand::find($this->brand);
}

public function createQuote()
{
    $user = auth()->user();
    $client = Client::whereUserId($user->id)->first();

    if (! $client) {
        Notification::make()
            ->danger()
            ->title('Client not found')
            ->send();
        return;
    }

    DB::beginTransaction();

    try {
        $total = $this->product->unit_price * $this->quantity;
// $template = \App\Models\InvoiceTemplate::where('is_default', true)->first();

        // 1️⃣ CREATE QUOTE (DRAFT)
        $quote = Quote::create([
            'client_id'           => $client->id,
            'quote_id'            => Quote::generateUniqueQuoteId(),
            'quote_date'          => now()->format('Y-m-d'),
            'due_date'            => now()->addDays(7)->format('Y-m-d'),
            'status'              => Quote::DRAFT, // ✅ DRAFT
            'discount_type'       => 0,
            'discount'            => 0,
            'discount_before_tax' => 0,
            // 'template_id' => $template?->id,

            'amount'              => $total,
            'final_amount'        => $total,
        ]);

        QuoteItem::create([
            'quote_id'     => $quote->id,
            'product_id'   => $this->product->id,
            'product_name' => $this->product->name,
            'quantity'     => $this->quantity,
            'price'        => $this->product->unit_price,
            'amount'       => $total,
            'total'        => $total,
        ]);

        // 2️⃣ CREATE INVOICE (DRAFT ONLY)
        $invoice = Invoice::create([
            'invoice_id'    => $quote->quote_id, // same reference
            'client_id'     => $client->id,
            'invoice_date'  => now()->format('Y-m-d'),
            'due_date'      => now()->addDays(7)->format('Y-m-d'),
            'amount'        => $total,
            'final_amount'  => $total,
            'status'        => Invoice::DRAFT, // ✅ DRAFT
            'discount_type' => 0,
            'discount'      => 0,
        ]);

        InvoiceItem::create([
            'invoice_id'   => $invoice->id,
            'product_id'   => $this->product->id,
            'product_name' => $this->product->name,
            'quantity'     => $this->quantity,
            'price'        => $this->product->unit_price,
            'total'        => $total,
        ]);

        DB::commit();

        Notification::make()
            ->success()
            ->title('Order placed successfully')
            ->send();

        // 3️⃣ REDIRECT → ORDERS (QUOTES LIST)
        return redirect()->route('filament.client.resources.quotes.index');

    } catch (\Exception $e) {
        DB::rollBack();

        Notification::make()
            ->danger()
            ->title($e->getMessage())
            ->send();
    }
}
public function mount(ClientProduct $product, $brand): void
{
    $this->product = $product;
    $this->brand = (int) $brand;
}





    public function increment()
    {
        $this->quantity++;
    }

    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

protected $rules = [
    'quantity' => 'required|integer|min:1|max:20',
];
public function redirectToCart()
{
    return redirect(\App\Filament\Client\Pages\MyCart::getUrl());
}


public function addToCart()
{
    $userId = Auth::id();

    $cart = Cart::where('user_id', $userId)
        ->where('product_id', $this->product->id)
        ->first();

    if ($cart) {
        // ✅ agar pehle se hai → selected quantity add karo
        $cart->quantity += $this->quantity;
        $cart->save();
    } else {
        // ✅ naya product → exact selected quantity save
        Cart::create([
            'user_id'    => $userId,
            'product_id' => $this->product->id,
            'quantity'   => $this->quantity,
        ]);
    }

    $this->addedToCart = true;

    Notification::make()
        ->success()
        ->title('Product added to cart')
        ->send();
}


}
