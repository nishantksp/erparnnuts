<x-filament::page>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4">
        @foreach ($this->getBrands() as $brand)
           <a href="{{ \App\Filament\Client\Pages\BrandProducts::getUrl([
    'brand' => $brand->id
]) }}"

               class="bg-white rounded-xl shadow-md hover:shadow-lg transition
                      px-3 pt-3 pb-2 text-center">

                <div class="w-full h-24 flex items-center justify-center">
                    <img
                        src="{{ $brand->getFirstMediaUrl('brand') ?: asset('assets/no-image.png') }}"
                        class="max-h-20 object-contain"
                    />
                </div>
hyy
                <div class="mt-2 text-sm font-medium text-gray-800">
                    {{ $brand->name }}
                </div>
            </a>
        @endforeach
    </div>
</x-filament::page>
