<x-filament::page class="cart-page">

@push('styles')
<style>
    /* âœ… ONLY CART PAGE PLACE ORDER BAR */
.cart-page {
    padding-bottom: 110px;
}

/* Floating order bar */
.cart-bottom-bar {
    position: fixed;
    bottom: 16px;
    left: 16px;
    right: 16px;
    z-index: 100;
    background-color: #16a34a; 
    border-radius: 99px;
}

.cart-bottom-bar button {
    max-width: 640px;
    margin: 0 auto;
    display: block;
    padding: 14px;
    font-weight: 600;
    color: white;
    border-radius: 99px;
}

/* Mobile */
@media (max-width: 1023px) {
    .cart-bottom-bar {
        left: 16px;
        right: 16px;
    }
}

/* Desktop – respect sidebar */




@media (min-width: 1024px) {
    .cart-bottom-bar {
        left: calc(var(--sidebar-width) + 24px);
        right: 24px;
    }
}



</style>
@endpush

<div class="space-y-4 p-4">

    @forelse ($this->items as $item)
        @php $product = $item->product; @endphp

      <div class="bg-white rounded-xl shadow p-4">

    <div class="flex gap-3 items-start">

        {{-- IMAGE --}}
        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
            <img
                src="{{ $product->product?->getFirstMediaUrl('product') ?: asset('images/default-product.jpg') }}"
                class="w-16 h-16 rounded-lg object-cover"
            />
        </div>

        {{-- DETAILS --}}
        <div class="flex-1 min-w-0">

            <div class="font-semibold text-sm text-gray-800 truncate">
                {{ $product->name }}
            </div>

            <div class="text-xs text-gray-500">
                {{ $product->category?->name }}
            </div>

            <div class="mt-1 text-sm font-semibold text-gray-800">
                ₹ {{ number_format($product->unit_price, 2) }}
            </div>

            <div class="text-xs text-gray-500">
                Qty: {{ $item->quantity }}
            </div>
        </div>

        {{-- TOTAL --}}
        <div class="text-sm font-semibold text-gray-900 whitespace-nowrap">
            ₹ {{ number_format($item->quantity * $product->unit_price, 2) }}
        </div>
    </div>

    {{-- REMOVE BUTTON --}}
    <button
        wire:click="remove({{ $item->id }})"
        class="mt-4 w-full py-2 rounded-lg border border-gray-300
               text-sm text-gray-700 hover:bg-red-50 transition">
        Remove
    </button>

</div>


    @empty
        <div class="col-span-full text-center text-gray-400 py-20">
            Your cart is empty
        </div>
    @endforelse

</div>


    {{-- FIXED PLACE ORDER BUTTON --}}
@if($this->items->count())
<div class="cart-bottom-bar">
    <button
        wire:click="placeOrder"
        class="w-full bg-green-600 hover:bg-green-700
               text-white font-semibold rounded-full py-3">
        Place Order
    </button>
</div>
@endif


@if(count($this->items))
<div wire:ignore>
    <script>
        if (!window.cartRefreshTimer) {
            window.cartRefreshTimer = setTimeout(() => {
                window.location.reload();
            }, 15 * 60 * 1000); // 15 minutes
        }
    </script>
</div>
@endif


</x-filament::page>




