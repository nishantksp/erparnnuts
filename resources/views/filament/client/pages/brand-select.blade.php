<x-filament::page>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4">

@foreach ($this->getBrands() as $brand)
    <a href="{{ \App\Filament\Client\Pages\FilteredProducts::getUrl([
        'category' => $category,
        'sub' => $sub,
        'brand' => $brand->id
    ]) }}"
       class="bg-white rounded-xl shadow p-4 text-center">

        <div class="font-medium text-gray-800">
            {{ $brand->name }}
        </div>
    </a>
@endforeach

</div>
</x-filament::page>
