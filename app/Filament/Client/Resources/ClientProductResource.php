<?php

namespace App\Filament\Client\Resources;

use App\Models\ClientProduct;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Client\Resources\ClientProductResource\Pages;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\ViewColumn;
use Filament\Facades\Filament;


class ClientProductResource extends Resource
{
    protected static ?string $model = ClientProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Price List';
    protected static ?int $navigationSort = 2;

    protected static ?string $pluralModelLabel = 'Price List';
public static function shouldRegisterNavigation(): bool
{
    $panel = filament()->getCurrentPanel();

    return $panel && $panel->getId() === 'client';
}

      public static function canViewAny(): bool
{
    return ! auth()->user()?->Client();
}
public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with([
            'product.media', // ðŸ”¥ image yahin se aayegi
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
    ->state(fn ($record) =>
        '<img src="' .
        (
            $record->product
                ? $record->product->getFirstMediaUrl('product')
                : asset('images/default-product.jpg')
        ) .
        '" class="h-10 w-10 rounded-full object-cover" />'
    ),


                TextColumn::make('name')
                    ->label('Product')
                    ->searchable()
                     ->wrap(),

                TextColumn::make('category.name')
                    ->label('Category'),

                // TextColumn::make('sub_category_label')
                //     ->label('Sub Category'),

                // TextColumn::make('brand.name')
                //     ->label('Brand'),

                // TextColumn::make('packing_label')
                //     ->label('Packing'),

    //             TextColumn::make('unit_price')
    //                 ->label('Price')
    //                 ->money('INR'),

    //             TextColumn::make('price_diff')
    // ->label('Price Status')
    // ->html()
    // ->state(function ($record) {

    //     if (! $record->last_price) {
    //         return '-';
    //     }

    //     $diff = $record->unit_price - $record->last_price;
    //     $amount = number_format(abs($diff), 2);

    //     if ($diff > 0) {
    //         return "<span style='color:#16a34a'>â–² {$amount}</span>";
    //     }

    //     if ($diff < 0) {
    //         return "<span style='color:#dc2626'>â–¼ {$amount}</span>";
    //     }

    //     return '-';
    // })

TextColumn::make('unit_price')
    ->label('Price')
    ->html()
    ->state(function ($record) {

        $price = '₹' . number_format($record->unit_price, 2);

        if (! $record->last_price) {
            return "<div>{$price}</div>";
        }

        $diff = $record->unit_price - $record->last_price;
        $amount = number_format(abs($diff), 2);

        if ($diff > 0) {
            $status = "<span style='color:#16a34a; font-size:12px;'>▲ {$amount}</span>";
        } elseif ($diff < 0) {
            $status = "<span style='color:#dc2626; font-size:12px;'>▼ {$amount}</span>";
        } else {
            $status = '';
        }

        return "
            <div class='flex flex-col leading-tight'>
                <span class='font-semibold'>{$price}</span>
                {$status}
            </div>
        ";
    })

    //           ViewColumn::make('quantity')
    // ->label('Qty')
    // ->view('filament.client.columns.quantity'),

            ])

        ->actions([

    // Action::make('addToCart')
    //     ->label('Add to Cart')
    //     ->icon('heroicon-o-shopping-cart')
    //     ->color('danger')
    //     ->action(function ($record, $livewire) {

    //         $cart = session('cart', []);

    //         // Ã°Å¸â€˜â€° agar product pehle se cart me hai
    //         if (isset($cart[$record->id])) {
    //             $cart[$record->id]['qty'] += 1;
    //         } else {
    //             // Ã°Å¸â€˜â€° pehli baar add ho raha
    //             $cart[$record->id] = [
    //                 'product_id' => $record->id,
    //                 'name'       => $record->name,
    //                 'price'      => $record->unit_price,
    //                 'qty'        => 1,
    //             ];
    //         }

    //         session(['cart' => $cart]);

    //         // Ã°Å¸â€˜â€° Cart Filament page par redirect
    //         $livewire->redirect(
    //             route('filament.client.pages.cart')
    //         );
    //     }),

])


            ->recordUrl(null)
            ->bulkActions([]);
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClientProducts::route('/'),
        ];
    }
}
