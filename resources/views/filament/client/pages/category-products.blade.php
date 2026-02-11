<div class="space-y-3">
    @forelse ($this->getProducts() as $product)
        <a href="{{ \App\Filament\Client\Pages\ProductDetail::getUrl([
            'product' => $product->id,
        ]) }}" class="block">

            <div class="flex gap-3 p-3 bg-white rounded-xl shadow items-center hover:bg-gray-50">
                <img
                    src="{{ $product->product?->getFirstMediaUrl('product') ?: asset('images/default-product.jpg') }}"
                    class="w-16 h-16 rounded-lg object-cover"
                />

                <div class="flex-1">
                    <div class="font-semibold">{{ $product->name }}</div>
                    <div class="text-sm text-gray-500">
                        {{ $product->category?->name }} • {{ $product->packing_label }}
                    </div>
                    <div class="text-green-600 font-bold">
                        ₹{{ number_format($product->unit_price, 2) }}
                    </div>
                </div>
            </div>

        </a>
    @empty
        <div class="text-center text-gray-500 py-10">
            No products available
        </div>
    @endforelse
</div>
