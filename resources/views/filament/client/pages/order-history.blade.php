<x-filament::page>

@if($orders->isEmpty())
    <p class="text-center text-gray-500">
        You have not placed any orders yet.
    </p>
@else

<div class="space-y-6">

    @foreach($orders as $order)
        <div class="border rounded-lg p-4">

            {{-- ORDER HEADER --}}
            <div class="flex justify-between items-center mb-3">
                <div>
                    <p class="font-semibold">
                        Order #{{ $order->id }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div class="text-right">
                    <p class="font-semibold">
                        ₹ {{ $order->total_amount }}
                    </p>

                    <x-filament::badge color="{{ $order->status_color }}">
                        {{ $order->status_label }}
                    </x-filament::badge>
                </div>
            </div>

            {{-- ORDER ITEMS --}}
            <table class="w-full text-sm border-t">
                <thead>
                    <tr class="border-b">
                        <th class="p-2 text-left">Product</th>
                        <th class="p-2 text-left">Qty</th>
                        <th class="p-2 text-left">Price</th>
                        <th class="p-2 text-left">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-b">
                            <td class="p-2">
                                {{ $item->product?->name ?? 'Product deleted' }}
                            </td>
                            <td class="p-2">{{ $item->qty }}</td>
                            <td class="p-2">₹ {{ $item->price }}</td>
                            <td class="p-2 font-semibold">
                                ₹ {{ $item->total }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    @endforeach

</div>

@endif

</x-filament::page>
