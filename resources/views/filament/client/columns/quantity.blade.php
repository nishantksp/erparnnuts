@php
    $product = $getRecord();
    $qty = session("qty_{$product->id}", 1);
@endphp

<div class="flex items-center gap-2">

    {{-- Minus --}}
    <button
        wire:click="qtyMinus({{ $product->id }})"
        class="px-2 py-1 border rounded text-gray-600 hover:bg-gray-100"
        @if($qty <= 1) disabled @endif>
        −
    </button>

    {{-- Quantity --}}
    <span class="min-w-[20px] text-center font-semibold">
        {{ $qty }}
    </span>

    {{-- Plus --}}
    <button
        wire:click="qtyPlus({{ $product->id }})"
        class="px-2 py-1 border rounded text-gray-600 hover:bg-gray-100">
        +
    </button>

</div>
