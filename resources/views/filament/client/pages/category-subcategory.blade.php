<x-filament::page>
<div class="grid grid-cols-12 gap-4 p-4">

    <div class="col-span-4 bg-white rounded-xl p-4">
        <h3 class="font-semibold mb-3">Sub Categories</h3>

        @foreach ($this->getSubCategories() as $sub)
            <a href="{{ \App\Filament\Client\Pages\BrandSelect::getUrl([
                'category' => $category,
                'sub' => $sub
            ]) }}"
               class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                {{ $sub }}
            </a>
        @endforeach
    </div>

    <div class="col-span-8 flex items-center justify-center text-gray-400">
        Select a sub category
    </div>

</div>
</x-filament::page>
