<x-filament::page>

    {{-- CATEGORY GRID --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4">

        @foreach ($this->getCategories() as $category)
            <div class="space-y-3">

                {{-- CATEGORY CARD --}}
                <button
                    wire:click="selectCategory({{ $category->id }})"
                    class="w-full bg-white rounded-xl shadow-md hover:shadow-lg transition
                           px-3 pt-3 pb-2 text-center
                           {{ $selectedCategoryId === $category->id ? 'ring-2 ring-blue-500' : '' }}">

                    {{-- IMAGE --}}
                    <div class="w-full h-[160px] flex items-center justify-center
                                bg-gray-100 rounded-xl overflow-hidden">
                        <img
                            src="{{ $category->getFirstMediaUrl(\App\Models\Category::IMAGE)
                                    ?: asset('assets/no-image.png') }}"
                            class="max-w-full max-h-full object-contain"
                        />
                    </div>

                    {{-- NAME --}}
                    <div class="mt-3 text-lg font-semibold text-gray-800">
                        {{ $category->name }}
                    </div>
                </button>

                {{-- CATEGORY SELECTED --}}
                @if ($selectedCategoryId === $category->id)

                    {{-- ================= BRAND SECTION ================= --}}
                    <div class="bg-white border rounded-xl p-3">
                        <div class="text-xs font-semibold text-gray-600 mb-2">
                            Select Brand
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach ($this->getBrandsByCategory($category->id) as $brand)
                                <button
                                    wire:click="selectBrand({{ $brand->id }})"
                                    class="border rounded-lg p-3 text-center transition
                                    {{ $selectedBrandId === $brand->id
                                        ? 'bg-blue-100 border-blue-400 font-semibold'
                                        : 'bg-gray-50 hover:shadow' }}">
                                    {{ $brand->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- ================= SUB CATEGORY SECTION ================= --}}
                    @if ($selectedBrandId)
<div class="bg-gray-50 border rounded-xl p-4">
    <div class="text-sm font-semibold text-gray-700 mb-3">
        Select Sub Category
    </div>

    <div class="flex flex-wrap gap-3">
        @foreach (
            $this->getSubCategoriesByCategoryAndBrand(
                $selectedCategoryId,
                $selectedBrandId
            ) as $sub
        )
            <a
                href="{{ \App\Filament\Client\Pages\FilteredProducts::getUrl([
                    'category' => $selectedCategoryId,
                    'brand'    => $selectedBrandId,
                    'sub'      => $sub->id,
                ]) }}"
                class="
                    px-4 py-2
                    min-w-[120px]
                    text-base font-medium
                    text-gray-800
                    text-center
                    rounded-xl
                    border border-gray-300
                    bg-white
                    hover:bg-blue-50
                    hover:border-blue-400
                    transition
                "
            >
                {{ $sub->name }}
            </a>
        @endforeach
    </div>
</div>


                    @endif
                @endif

            </div>
        @endforeach

    </div>

</x-filament::page>
