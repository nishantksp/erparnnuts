<x-filament::page>

<div class="space-y-3 p-4">
@forelse ($this->getProducts() as $product)

<a href="{{ \App\Filament\Client\Pages\ProductDetail::getUrl([
    'product' => $product->id,
    'brand' => $this->brand
]) }}"

class="block">

    <div class="flex gap-3 p-3 bg-white rounded-xl shadow
                items-center hover:bg-gray-50 transition">

        {{-- IMAGE --}}
       <img
                src="{{ $product->product?->getFirstMediaUrl('product')
                        ?: asset('assets/no-image.png') }}"
                class="w-16 h-16 rounded-lg object-cover"
            />

        {{-- INFO --}}
        <div class="flex-1">
            <div class="font-semibold text-gray-800">
                {{ $product->name }}
            </div>

            <div class="text-sm text-gray-500">
                {{ $product->category?->name }} • {{ $product->packing_label }}
            </div>

           {{-- PRICE --}}
<div style="font-weight:600;">
    ₹{{ number_format($product->unit_price, 2) }}
</div>

{{-- PRICE STATUS --}}
@php
    $lastPrice = $product->last_price;
@endphp

@if ($lastPrice)
    @php
        $diff = $product->unit_price - $lastPrice;
        $amount = number_format(abs($diff), 2);
    @endphp

    {{-- PRICE UP → GREEN --}}
    @if ($diff > 0)
        <div style="color:#16a34a; font-size:13px; font-weight:600;">
            &#9650; {{ $amount }}
        </div>

    {{-- PRICE DOWN → RED --}}
    @elseif ($diff < 0)
        <div style="color:#dc2626; font-size:13px; font-weight:600;">
            &#9660; {{ $amount }}
        </div>

    {{-- NO CHANGE --}}
    @else
        <div style="color:#9ca3af; font-size:13px;">
            —
        </div>
    @endif
@else
    <div style="color:#9ca3af; font-size:13px;">
        —
    </div>
@endif

        </div>
    </div>

@empty
    <div class="text-center text-gray-500 py-10">
        No products available
    </div>
@endforelse
</div>

</x-filament::page>
