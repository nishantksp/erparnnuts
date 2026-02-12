<?php

namespace App\Filament\Client\Resources;

use App\Models\ClientProduct;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Client\Resources\ClientProductDuplicateResource\Pages;
use Filament\Tables\Columns\TextColumn;
use Filament\Facades\Filament;
use Filament\Tables\Columns\ViewColumn;

class ClientProductDuplicateResource extends Resource
{
    protected static ?string $model = ClientProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationLabel = 'Price List';
    protected static ?string $pluralModelLabel = 'Price List test hi';
    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        $panel = filament()->getCurrentPanel();
        return $panel && $panel->getId() === 'client';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'product.media',
            'category',
            'brand',
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
 TextColumn::make('product_image')
    ->label('Image')
    ->html()
    ->state(function ($record) {

        $image = $record->product
            ? $record->product->getFirstMediaUrl('product')
            : asset('images/default-product.jpg');

        $category = $record->category?->name ?? '';

        return "
            <div class='flex flex-col items-center gap-1'>
                <img 
                    src='{$image}' 
                    class='h-10 w-10 rounded-full object-cover'
                />

                <!-- MOBILE ONLY -->
                <span class='text-xs text-gray-600 md:hidden'>
                <p>Cat-Name</p>
                    {$category}
                </span>
            </div>
        ";
    }),


                TextColumn::make('name')
                    ->label('Product')
                    ->searchable()
                    ->wrap(),
          TextColumn::make('category.name')
    ->label('Category')
    ->visibleFrom('md'),





                TextColumn::make('unit_price')
                    ->label('Price')
                     ->extraAttributes([
        // 👇 THIS IS THE KEY
        'class' => 'w-full flex justify-center md:table-cell md:text-left',
    ])
                    ->html()
                    ->state(function ($record) {

                        $price = '₹' . number_format($record->unit_price, 2);

                        if (! $record->last_price) {
                            return "<div>{$price}</div>";
                        }

                        $diff = $record->unit_price - $record->last_price;
                        $amount = number_format(abs($diff), 2);

                        if ($diff > 0) {
                            $status = "<span style='color:#16a34a;font-size:12px'>▲ {$amount}</span>";
                        } elseif ($diff < 0) {
                            $status = "<span style='color:#dc2626;font-size:12px'>▼ {$amount}</span>";
                        } else {
                            $status = '';
                        }

                        return "
                            <div class='flex flex-col leading-tight'>
                                <span class='font-semibold'>{$price}</span>
                                {$status}
                            </div>
                        ";
                    }),
                    ViewColumn::make('add_to_cart')
    ->label('Cart Buy')
     ->extraAttributes([
        // 👇 IMPORTANT
        'class' => 'w-full flex justify-center md:table-cell',
    ])
    ->view('filament.client.columns.category-add-to-cart'),

            ])
            ->actions([])
            ->recordUrl(null)
            ->bulkActions([]);
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClientProductDuplicates::route('/'),
        ];
    }
}
