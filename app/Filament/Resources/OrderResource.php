<?php

namespace App\Filament\Resources;

use App\Models\Order;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Table;
use Filament\Forms\Form;
use App\Filament\Resources\OrderResource\Pages;
use Filament\Notifications\Notification;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Filament\Tables\Actions\ActionGroup;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Orders';
    protected static ?string $pluralModelLabel = 'Orders';

    public static function shouldRegisterNavigation(): bool
    {
        return filament()->getCurrentPanel()?->getId() === 'admin';
    }
   public static function canViewAny(): bool
{
    return ! auth()->user()?->isDispatchAdmin();
}
    public static function table(Table $table): Table
    {
        return $table
        ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Order #')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->default('Guest'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('INR'),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'processing',
                        'info' => 'dispatched',
                        'success' => 'delivered',
                    ])
                    ->label('Status'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('action')
                    ->label('Action'),
                    // ->money('INR'),
            ])

            // 👇 ACTIONS (View + Edit + WhatsApp)
            ->actions([
    ActionGroup::make([
        Tables\Actions\ViewAction::make(),
        Tables\Actions\EditAction::make(),

        Tables\Actions\Action::make('send_whatsapp')
            ->label('Send WhatsApp')
            ->icon('heroicon-o-chat-bubble-oval-left-ellipsis')
            ->color('success')
            ->modalHeading('Send Order on WhatsApp')
            ->modalSubmitActionLabel('Send')
            ->form([
                PhoneInput::make('phone')
                    ->label('Phone Number')
                    ->defaultCountry('IN')
                    ->required(),
            ])
            ->action(function (Order $record, array $data) {

                $name = $record->user->name ?? 'Customer';
                $phone = $data['phone'];
                $orderNo = $record->id;
                $amount = number_format($record->total_amount, 2);
                $status = ucfirst(str_replace('_', ' ', $record->status));

                $message =
                    "Hello *{$name}*,\n\n" .
                    "Your order *#{$orderNo}* status update:\n\n" .
                    "Status: {$status}\n" .
                    "Total Amount: ₹{$amount}\n\n" .
                    "Thank you for shopping with us.";

                $url = "https://web.whatsapp.com/send?phone={$phone}&text=" . urlencode($message);

                return redirect()->away($url);
            }),
    ])
        ->icon('heroicon-o-ellipsis-vertical')
        ->label(''),
])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([]),
            ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order Info')
                    ->schema([
                        Forms\Components\TextInput::make('id')
                            ->label('Order ID')
                            ->disabled(),

                        Forms\Components\TextInput::make('total_amount')
                            ->label('Total Amount')
                            ->disabled(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'processing' => 'Processing',
                                'dispatched' => 'Dispatched',
                                'delivered' => 'Delivered',
                            ])
                            ->required(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view'  => Pages\ViewOrder::route('/{record}'),
            'edit'  => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
