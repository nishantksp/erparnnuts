<?php

namespace App\Filament\Resources;

use App\Models\Brand;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use App\Filament\Resources\BrandResource\Pages;
use App\AdminDashboardSidebarSorting;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Brands';

    protected static ?string $pluralLabel = 'Brands';
    protected static ?int $navigationSort =
    AdminDashboardSidebarSorting::BRANDS->value;

    // protected static ?string $navigationGroup = 'Products'; // optional (Products/Categories ke sath)
public static function canViewAny(): bool
{
    return ! auth()->user()?->isDispatchAdmin();
}

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Brand Name')
                    ->required()
                    ->unique('brands', 'name', ignoreRecord: true)
                    ->maxLength(191),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Brand')
                    ->searchable()
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->iconButton()
                    ->successNotificationTitle('Brand updated successfully'),

                Tables\Actions\DeleteAction::make()
                    ->iconButton()
                    ->successNotificationTitle('Brand deleted successfully'),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBrands::route('/'),
        ];
    }
}
