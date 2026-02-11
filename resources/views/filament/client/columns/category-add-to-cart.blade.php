<div
    x-data="{
        qty: 0,
        added: false
    }"
    x-bind:key="'qty-row-' + {{ $getRecord()->id }}"
    class="space-y-3 flex flex-col items-center"
>
    {{-- Quantity Controls --}}
    <div class="flex items-center gap-3">
        <button
            type="button"
            @click="if(qty > 0) qty--"
            class="w-8 h-8 flex items-center justify-center
                   rounded-full bg-gray-200 text-gray-700
                   font-bold text-lg hover:bg-gray-300 transition">
            −
        </button>

        <span
            class="min-w-[32px] text-center text-sm font-semibold text-gray-800"
            x-text="qty"></span>

        <button
            type="button"
            @click="qty++"
            class="w-8 h-8 flex items-center justify-center
                   rounded-full bg-gray-200 text-gray-700
                   font-bold text-lg hover:bg-gray-300 transition">
            +
        </button>
    </div>

    {{-- ADD / VIEW CART --}}
    <template x-if="!added">
        <button
            type="button"
            @click="
                if (qty === 0) {
                    $wire.notifySelectQuantity();
                    return;
                }

                $wire.addToCartFromTable({{ $getRecord()->id }}, qty)
                    .then(() => added = true);
            "
            class="w-full flex items-center justify-center gap-2
                   bg-green-600 hover:bg-green-700
                   text-white text-sm font-semibold
                   py-2 rounded-xl shadow transition"
                   style=" width: 100%; display: flex; align-items: center; justify-content: center; gap: 6px; background-color: #16a34a; color: #ffffff; font-size: 14px; font-weight: 600; padding: 8px 0; border-radius: 12px; border: none; cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,0.15); transition: background-color 0.2s ease; "
        >
            Add to Cart
        </button>
    </template>

    <template x-if="added">
        <a
            href="{{ route('filament.client.pages.my-cart') }}"
            class="w-full text-center
                   bg-blue-600 hover:bg-blue-700
                   text-white text-sm font-semibold
                   py-2 rounded-xl shadow transition"
                   style=" width: 100%; display: flex; align-items: center; justify-content: center; gap: 6px; background-color: #16a34a; color: #ffffff; font-size: 14px; font-weight: 600; padding: 8px 0; border-radius: 12px; border: none; cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,0.15); transition: background-color 0.2s ease; "
        >
            View Cart
        </a>
    </template>

    {{-- ORDER NOW --}}
  <!--   <button
        type="button"
        @click="
            if (qty === 0) {
                $wire.notifySelectQuantity();
                return;
            }

            $wire.orderSingleProduct({{ $getRecord()->id }}, qty)
        "
        wire:loading.attr="disabled"
        class="w-full bg-green-600 hover:bg-green-700
               text-white text-sm font-semibold
               py-2 rounded-xl shadow transition"
    >
        Order Now
    </button> -->
    {{-- CHECKOUT --}}
<button
    type="button"
    @click="
        if (qty === 0) {
            $wire.notifySelectQuantity();
            return;
        }

        $wire.checkoutFromTable({{ $getRecord()->id }}, qty);
    "
    wire:loading.attr="disabled"
    class="w-full bg-blue-600 hover:bg-blue-700
           text-white text-sm font-semibold
           py-2 rounded-xl shadow transition"
           style=" width: 100%; background-color: #16a34a; color: #ffffff; font-size: 14px; font-weight: 600; padding: 10px 0; border-radius: 10px; border: none; cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,0.12); transition: background-color 0.2s ease, transform 0.1s ease; "
>
    Checkout
</button>

</div>
