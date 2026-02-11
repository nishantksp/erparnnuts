<x-filament::page>

@if(empty($cart))
    <p class="text-center text-gray-500">Your cart is empty.</p>
@else
<div
    x-data="{
        expiresAt: {{ $expiresAt }},
        now: Math.floor(Date.now() / 1000),
        init() {
            setInterval(() => {
                this.now++;
                if (this.now >= this.expiresAt) {
                    $wire.refreshCart();
                }
            }, 1000);
        }
    }"
    class="mb-4 p-3 rounded-lg bg-yellow-50 border border-yellow-200 text-sm text-yellow-800"
>
    <p class="font-medium">
        The order will refresh after 15 minutes with latest rates if not placed.
    </p>

    <p class="mt-1">
        Refreshing in
        <span class="font-semibold"
              x-text="Math.max(expiresAt - now, 0)"></span>
        seconds
    </p>
</div>

<table class="w-full border">
    <thead>
        <tr class="border-b">
            <th class="p-2 text-left">Product</th>
            <th class="p-2 text-left">Qty</th>
            <th class="p-2 text-left">Price</th>
            <th class="p-2 text-left">Total</th>
            <th class="p-2 text-left">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($cart as $item)
            <tr class="border-b">
                <td class="p-2">{{ $item['name'] }}</td>

                {{-- Quantity --}}
                <td class="p-2">
                    <div class="flex gap-2 items-center">
                        <button wire:click="qtyMinus({{ $item['product_id'] }})"
                            class="px-2 border">−</button>

                        <span>{{ $item['qty'] }}</span>

                        <button wire:click="qtyPlus({{ $item['product_id'] }})"
                            class="px-2 border">+</button>
                    </div>
                </td>

                <td class="p-2">₹ {{ $item['price'] }}</td>

                <td class="p-2 font-semibold">
                    ₹ {{ $item['price'] * $item['qty'] }}
                </td>

                {{-- ACTIONS --}}
         <td class="p-2">
    <div class="flex gap-2">

        {{-- BUY SINGLE --}}
        <x-filament::button
            wire:click="buySingle({{ $item['product_id'] }})"
            color="success"
            size="sm">
            Buy
        </x-filament::button>

        {{-- REMOVE --}}
        <x-filament::button
            wire:click="removeItem({{ $item['product_id'] }})"
            color="danger"
            size="sm">
            Remove
        </x-filament::button>

    </div>
</td>



            </tr>
        @endforeach
    </tbody>
</table>

{{-- FOOTER --}}
<div class="flex justify-between mt-6">
    <div>
        <p class="font-bold">Status:</p>
        <span class="px-3 py-1 rounded bg-yellow-100">
            {{ str_replace('_', ' ', $status) }}
        </span>
    </div>

    <div class="text-right">
        <p class="font-bold">Grand Total</p>
        <p class="text-xl">₹ {{ $this->total }}</p>

        <x-filament::button
            color="success"
            wire:click="checkout"
            class="mt-2">
            Checkout All
        </x-filament::button>
    </div>
</div>

@endif

</x-filament::page>
