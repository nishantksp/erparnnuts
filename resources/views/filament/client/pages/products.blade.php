<x-filament::page>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Products</h1>

        <div class="rounded-xl border bg-white overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">SKU</th>
                        <th class="px-6 py-3 text-right">Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($products as $product)
                        <tr>
                            <td class="px-6 py-3">{{ $product->name }}</td>
                            <td class="px-6 py-3">{{ $product->sku }}</td>
                            <td class="px-6 py-3 text-right font-semibold">
                                ₹ {{ number_format($product->price, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament::page>
