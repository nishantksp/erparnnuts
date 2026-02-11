<x-filament::page>
@push('styles')
<style>
    .product-image-box {
        height: 250px;              /* ðŸ‘ˆ yahin se control karo */
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
    }

    .product-image-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>
@endpush


    <div class="pb-24 space-y-3">

        {{-- Product Image --}}
     

<div class="rounded-xl shadow product-image-box">
    <img
        src="{{ $product->product?->getFirstMediaUrl('product') ?: asset('images/default-product.jpg') }}"
        alt="{{ $product->name }}"
    />
</div>




        {{-- Product Title + Price --}}
        <div class="bg-white rounded-xl shadow p-4 space-y-2">
              {{-- PRODUCT NAME --}}
    <h2 class="text-lg font-semibold leading-snug">
        {{ $product->name }}
    </h2>

    {{-- CATEGORY • SUB CATEGORY • BRAND --}}
    <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">

    <!--    @if($product->category)-->
    <!--        <div>-->
    <!--        <span class="font-semibold text-gray-700">Category:</span>-->
    <!--        <span>{{ $product->category->name }}</span>-->
    <!--    </div>-->
    <!--    @endif-->

     
    <!--@if($product->subCategory)-->
    <!--    <div>-->
    <!--        <span class="font-semibold text-gray-700">Sub Category:</span>-->
    <!--        <span>{{ $product->subCategory->name }}</span>-->
    <!--    </div>-->
    <!--@endif-->

    <!--@if($this->brand)-->
    <!--    <div>-->
    <!--        <span class="font-semibold text-gray-700">Brand:</span>-->
    <!--        <span>{{ \App\Models\Brand::find($this->brand)?->name }}</span>-->
    <!--    </div>-->
    <!--@endif-->



        {{-- Packing --}}
        @if($product->packing_label)
            <span class="px-2 py-0.5 bg-gray-50 rounded-full">
                {{ $product->packing_label }}
            </span>
        @endif
    </div>


            <div class="flex items-center justify-between pt-2">
                {{-- PRICE --}}
<div style="font-size:24px; font-weight:700; color:#111;">
    &#8377;{{ number_format($product->unit_price, 2) }}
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

        {{-- Packing / Unit --}}
        <div class="bg-white rounded-xl shadow p-4 space-y-2">
            <div class="text-sm font-semibold">Kilograms</div>

            <div class="border rounded-lg px-3 py-2 text-sm bg-gray-50">
                {{ $product->packing_label }}
            </div>
        </div>

       {{-- Quantity Selector --}}
<div class="bg-white rounded-xl shadow p-4 space-y-3">
    <div class="font-semibold text-sm">Select Quantity</div>

    {{-- Pills --}}
   <div class="flex gap-2 flex-wrap">
    @foreach ([1, 2, 5, 10] as $qty)
        <button
            wire:click="$set('quantity', {{ $qty }})"
            class="px-4 py-2 rounded-lg transition
                {{ $quantity == $qty
                    ? 'text-green bg-green-600
               hover:bg-green-700
               transition text-sm font-semibold shadow'
                    : 'bg-white text-black-600 border border-green-300 hover:bg-green-50' }}">
            {{ $qty }}
        </button>
    @endforeach
</div>


    {{-- Manual Input --}}
    <div class="flex items-center gap-2">
        <input
            type="number"
            min="1"
            wire:model.lazy="quantity"
            class="w-24 px-3 py-2 rounded-lg border border-gray-300
                   focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm"
            placeholder="Enter Qty" />

        <span class="text-sm text-gray-500">
            {{ $quantity }}
            <!--{{ $product->packing_label }}-->
        </span>
    </div>

    {{-- Info --}}
    <div style="font-size:12px; color:#6b7280;">
    Total weight: {{ $quantity }} &#215; {{ $product->packing_label }}
</div>

</div>


       {{-- Description --}}
<div class="bg-white rounded-xl shadow p-4 space-y-1">
    <div class="font-semibold text-sm">Short Description</div>

    <p class="text-sm text-gray-600">
        {{ $product->description ?? 'No description available.' }}
    </p>
</div>

    </div>
 @if (session()->has('success'))
    <div class="mb-3 text-green-700 bg-green-100 px-4 py-2 rounded-lg">
        {{ session('success') }}
    </div>
@endif
 {{-- Action Buttons --}}
<div class="bg-white rounded-2xl shadow-sm p-4">
    <div class="flex gap-3">
      <button
    onclick="window.history.back()"
    class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold bg-gray-50 hover:bg-gray-100">
    Back
</button>

<!--  <button-->
<!--    wire:click="createQuote"-->
<!--    class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold bg-gray-50 hover:bg-gray-100">-->
<!--    Bid-->
<!--</button>-->
  <button
    @if($addedToCart)
        wire:click="redirectToCart"
    @else
        wire:click="addToCart"
    @endif
    class="flex-1 py-3 rounded-xl border border-gray-300
           text-gray-700 font-semibold bg-gray-50 hover:bg-gray-100 transition">

    {{ $addedToCart ? 'View Cart' : 'Add to Cart' }}
</button>


    </div>
</div>



</x-filament::page>
