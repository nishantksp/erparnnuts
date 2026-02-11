<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Product;
use App\Models\Category;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Faker\Provider\ar_EG\Text;
use Filament\Resources\Resource;
use App\AdminDashboardSidebarSorting;
use Filament\Forms\Components\Select;
use Filament\Support\Enums\FontWeight;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProductsResource\Pages;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use App\Filament\Resources\ProductsResource\RelationManagers;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\Hidden;
use App\Models\Brand;
use Filament\Tables\Enums\ActionsPosition;



class ProductsResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    
    protected static ?int $navigationSort = AdminDashboardSidebarSorting::PRODUCTS->value;
    public static function canViewAny(): bool
{
    return ! auth()->user()?->isDispatchAdmin();
}

    public static function getNavigationLabel(): string
    {
        return __('messages.products');
    }

    public static function getPluralLabel(): string
    {
        return __('messages.products');
    }

  public static function form(Form $form): Form
{
    return $form
        ->schema([
            Section::make()
                ->schema([

                    // ðŸ”¹ Product Name
                    TextInput::make('name')
                        ->required()
                        ->label(__('messages.common.name') . ':')
                        ->validationAttribute(__('messages.common.name'))
                        ->placeholder(__('messages.common.name'))
                        ->maxLength(255),

                    // ðŸ”¹ Product Code (Auto)
                    TextInput::make('code')
                        ->required()
                        ->default(fn () => strtoupper(Str::random(6)))
                        ->unique('products', 'code', ignoreRecord: true)
                        ->readOnly()
                        ->label(__('messages.product.code') . ':')
                        ->placeholder(__('messages.product.code'))
                        ->validationAttribute(__('messages.product.code')),

                    // ðŸ”¹ Category
                    Select::make('category_id')
    ->required()
    ->options(Category::pluck('name', 'id'))
    ->reactive()
    ->native(false)
    ->afterStateUpdated(fn (callable $set) => $set('sub_category', null)),

Select::make('sub_category_id')
    ->label('Sub Category')
    ->options(function (callable $get) {
        $categoryId = $get('category_id');

        if (! $categoryId) {
            return [];
        }

        return \App\Models\SubCategory::where('category_id', $categoryId)
            ->pluck('name', 'id');
    })
    ->required()
    ->disabled(fn (callable $get) => ! $get('category_id'))
    ->searchable()
    ->native(false),




                    // ðŸ”¹ Brand
                   Select::make('brand_id')
    ->label('Brand')
    ->options(
        Brand::where('is_active', 1)->pluck('name', 'id')
    )
    ->searchable()
    ->native(false)
    ->required(),



                    // ðŸ”¹ Packing (KG)
                    TextInput::make('packing_kg')
                        ->label('Packing (KG)')
                        ->numeric()
                        ->placeholder('e.g. 0.5')
                        ->suffix('KG')
                        ->minValue(0.01),

                    // ðŸ”¹ Last Price
                    TextInput::make('last_price')
                        ->label('Last Price')
                        ->numeric()
                        ->prefix('â‚¹')
                        ->minValue(0)
                        ->disabled()
    ->dehydrated(true),
                   

                    // ðŸ”¹ Current Price (Unit Price)
                    TextInput::make('unit_price')
                        ->required()
                        ->label(__('messages.product.unit_price') . ':')
                        ->placeholder(__('messages.product.unit_price'))
                        ->numeric()
                        ->minValue(1)
                        ->prefix('â‚¹')
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, $get) {
                            if ($get('last_price')) {
                                if ($state > $get('last_price')) {
                                    $set('price_status', 'up');
                                } elseif ($state < $get('last_price')) {
                                    $set('price_status', 'down');
                                }
                            }
                        })
                        ->validationAttribute(__('messages.product.unit_price')),

                    // ðŸ”¹ Hidden Price Status
                    Hidden::make('price_status'),

                    // ðŸ”¹ Description
                    Textarea::make('description')
                        ->label(__('messages.product.description') . ':')
                        ->placeholder(__('messages.product.description'))
                        ->rows(5),

                    // ðŸ”¹ Product Image
                    SpatieMediaLibraryFileUpload::make('product')
                        ->label(__('messages.product.image') . ':')
                         ->disk('public')
                        ->collection(Product::IMAGE),

                ])->columns(3),
        ]);
}


    public static function table(Table $table): Table
{
    return $table
        ->defaultSort('id', 'desc')
        ->actionsPosition(ActionsPosition::BeforeColumns)

        ->columns([

            // ðŸ”¹ Product Image
            SpatieMediaLibraryImageColumn::make('product')
    ->label(__('messages.product.image'))
    ->collection(Product::IMAGE)
    ->circular()
    ->defaultImageUrl(asset('images/default-product.jpg'))
    ->width(50)
    ->height(50)
    ->sortable(['name'])
    ->visibleFrom('md'), // ✅ mobile hide, desktop same


            // ðŸ”¹ Product Name + Code
            TextColumn::make('name')
                ->label('Products')
                ->html()
                ->color('primary')
                ->formatStateUsing(fn ($record) =>
                    "<a href=" . self::getUrl('view', ['record' => $record]) . ">{$record->name}</a>"
                )
                ->description(fn (Product $record) => $record->code)
                ->weight(FontWeight::SemiBold)
                ->searchable(['name', 'code']),

            // ðŸ”¹ Category
            TextColumn::make('category.name')
                ->label(__('messages.product.category'))
                ->visibleFrom('md')
                ->searchable()
                ->sortable(),

            // ðŸ”¹ Sub Category
           TextColumn::make('subCategory.name')
    ->label('Sub Category')
    ->visibleFrom('md')
    ->sortable()
    ->searchable(),


            // ðŸ”¹ Brand
           TextColumn::make('brand.name')
    ->label('Brand')
    ->visibleFrom('md')
    ->searchable()
    ->sortable()
    ->toggleable(),



            // ðŸ”¹ Packing (KG)
            TextColumn::make('packing_kg')
                ->label('Packing')
                ->visibleFrom('md')
                ->formatStateUsing(fn ($state) => $state ? $state . ' KG' : '-')
                ->sortable()
                ->toggleable(),
                
//  TextColumn::make('price_status')
//     ->label('Price Status')
//     ->html()
//     ->visibleFrom('md')
//     ->formatStateUsing(function (Product $record) {

//         if (! $record->last_price || ! $record->unit_price) {
//             return '-';
//         }

//         $difference = $record->unit_price - $record->last_price;
//         $amount = getCurrencyAmount(abs($difference), true);

//         if ($difference > 0) {
//             return "<span style='color:#16a34a; font-weight:600; display:inline-flex; align-items:center; gap:4px;'>
//                     â–² {$amount}
//                 </span>";
//         }

//         if ($difference < 0) {
//             return "<span style='color:#dc2626; font-weight:600; display:inline-flex; align-items:center; gap:4px;'>
//                     â–¼ {$amount}
//                 </span>";
//         }

//         return '-';
//     })
//     ->sortable()
//     ->toggleable(),
            // ðŸ”¹ Last Price
            TextColumn::make('last_price')
                ->label('Last Price')
                ->visibleFrom('md')
                ->formatStateUsing(fn ($record) =>
                    $record->last_price
                        ? getCurrencyAmount($record->last_price, true)
                        : '-'
                )
                ->sortable()
                ->toggleable(),

            // ðŸ”¹ Current Price
         TextColumn::make('unit_price')
    ->label('Price')
    ->html()
    ->formatStateUsing(function (Product $record) {

        $price = getCurrencyAmount($record->unit_price, true);

        // price status calculate
        if (! $record->last_price) {
            return "<strong>{$price}</strong>";
        }

        $diff = $record->unit_price - $record->last_price;
        $amount = getCurrencyAmount(abs($diff), true);

        if ($diff > 0) {
            $status = "<span style='color:#16a34a; font-weight:600;'>▲ {$amount}</span>";
        } elseif ($diff < 0) {
            $status = "<span style='color:#dc2626; font-weight:600;'>▼ {$amount}</span>";
        } else {
            $status = '';
        }

        // 🔥 Mobile + Desktop both
        return "<div>
                    <strong>{$price}</strong><br>
                    {$status}
                </div>";
    })
    ->sortable()
    ->searchable(),


            // ðŸ”¹ Price Status (UP / DOWN with color)
          



        ])
        ->filters([
            //
        ])
        ->actionsColumnLabel(__('messages.common.action'))
        ->recordUrl(false)
        ->actions([
            Tables\Actions\ViewAction::make()
                ->iconButton()
                ->hidden(),

            Tables\Actions\EditAction::make()
                ->iconButton()
                ->successNotificationTitle(__('messages.flash.product_updated_successfully')),

            Tables\Actions\DeleteAction::make()
                ->iconButton()
                ->successNotificationTitle(__('messages.flash.product_deleted_successfully')),
        ])
        ->bulkActions([
            //
        ])
        ->paginated([10, 25, 50]);
}

protected static function mutateFormDataBeforeSave(array $data): array
{
    if (! empty($data['id'])) {
        $product = Product::find($data['id']);

        if ($product && $product->unit_price != $data['unit_price']) {
            $data['last_price'] = $product->unit_price;
        }
    }

    return $data;
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProducts::route('/create'),
            'edit' => Pages\EditProducts::route('/{record}/edit'),
            'view' => Pages\ViewProducts::route('/{record}/view'),
        ];
    }
    public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()->with('brand');
}

}
