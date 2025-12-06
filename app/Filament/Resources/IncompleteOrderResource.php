<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncompleteOrderResource\Pages;
use App\Filament\Resources\IncompleteOrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IncompleteOrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $modelLabel = 'Incomplete Order';

    protected static ?string $navigationIcon = 'heroicon-o-archive-box-arrow-down';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status', 'incomplete');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order Items')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->relationship('product', 'title')
                                    ->searchable()
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, \Filament\Forms\Set $set, \Filament\Forms\Get $get) {
                                        $product = \App\Models\Product::find($state);
                                        $set('unit_price', $product?->price ?? 0);

                                        $area = $get('../../delivery_area') ?? 'inside';
                                        $shippingRate = $area === 'outside'
                                            ? (float) ($product?->shipping_outside ?? 0)
                                            : (float) ($product?->shipping_inside ?? 0);
                                        $quantity = (int) ($get('quantity') ?? 1);
                                        $set('item_total_shipping', $shippingRate * $quantity);
                                    })
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('quantity')
                                    ->numeric()
                                    ->default(1)
                                    ->required()
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, \Filament\Forms\Set $set, \Filament\Forms\Get $get) {
                                        $productId = $get('product_id');
                                        $product = \App\Models\Product::find($productId);

                                        $area = $get('../../delivery_area') ?? 'inside';
                                        $shippingRate = $area === 'outside'
                                            ? (float) ($product?->shipping_outside ?? 0)
                                            : (float) ($product?->shipping_inside ?? 0);

                                        $set('item_total_shipping', $shippingRate * (int) ($state ?? 0));
                                    })
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('unit_price')
                                    ->numeric()
                                    ->label('Unit Price')
                                    ->prefix('Tk')
                                    ->required()
                                    ->dehydrated()
                                    ->disabled()
                                    ->columnSpan(1),
                                Forms\Components\TextInput::make('item_total_shipping')
                                    ->label('Shipping')
                                    ->numeric()
                                    ->prefix('Tk')
                                    ->dehydrated(false)
                                    ->disabled()
                                    ->formatStateUsing(function (\Filament\Forms\Get $get) {
                                        $productId = $get('product_id');
                                        if (!$productId)
                                            return 0;

                                        $product = \App\Models\Product::find($productId);
                                        if (!$product)
                                            return 0;

                                        $area = $get('../../delivery_area') ?? 'inside';
                                        $rate = $area === 'outside'
                                            ? (float) ($product->shipping_outside ?? 0)
                                            : (float) ($product->shipping_inside ?? 0);

                                        return $rate * (int) ($get('quantity') ?? 0);
                                    })
                                    ->columnSpan(1),
                            ])
                            ->live()
                            ->columns(5)
                            ->afterStateUpdated(function (\Filament\Forms\Get $get, \Filament\Forms\Set $set) {
                                $items = $get('items') ?? [];
                                $productIds = collect($items)->pluck('product_id')->filter();
                                $products = \App\Models\Product::findMany($productIds);
                                $area = $get('delivery_area') ?? 'inside';

                                $shippingTotal = collect($items)->sum(function ($item) use ($products, $area) {
                                    $product = $products->find($item['product_id'] ?? null);
                                    if (!$product)
                                        return 0;

                                    $rate = $area === 'outside'
                                        ? (float) ($product->shipping_outside ?? 0)
                                        : (float) ($product->shipping_inside ?? 0);

                                    return $rate * (int) ($item['quantity'] ?? 0);
                                });

                                $set('shipping_cost', $shippingTotal);

                                $subtotal = collect($items)->sum(fn($item) => (int) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0));
                                $set('total', $subtotal + $shippingTotal);
                            })
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Customer Info')
                            ->schema([
                                Forms\Components\TextInput::make('customer_name')->label('Name'),
                                Forms\Components\TextInput::make('customer_phone')->label('Phone'),
                                Forms\Components\Textarea::make('customer_address')->label('Address')->columnSpanFull(),
                            ])->columns(2),

                        Forms\Components\Section::make('Order Totals')
                            ->schema([
                                Forms\Components\Select::make('delivery_area')
                                    ->options([
                                        'inside' => 'Inside Dhaka',
                                        'outside' => 'Outside Dhaka',
                                    ])
                                    ->live()
                                    ->afterStateUpdated(function ($state, \Filament\Forms\Get $get, \Filament\Forms\Set $set) {
                                        $items = $get('../../items') ?? [];
                                        $productIds = collect($items)->pluck('product_id')->filter();
                                        $products = \App\Models\Product::findMany($productIds);

                                        $shippingTotal = collect($items)->sum(function ($item) use ($products, $state) {
                                            $product = $products->find($item['product_id'] ?? null);
                                            if (!$product)
                                                return 0;

                                            $rate = $state === 'outside'
                                                ? (float) ($product->shipping_outside ?? 0)
                                                : (float) ($product->shipping_inside ?? 0);

                                            return $rate * (int) ($item['quantity'] ?? 0);
                                        });

                                        $set('shipping_cost', $shippingTotal);

                                        $subtotal = collect($items)->sum(fn($item) => (int) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0));
                                        $set('total', $subtotal + $shippingTotal);
                                    }),
                                Forms\Components\TextInput::make('shipping_cost')
                                    ->numeric()
                                    ->prefix('Tk')
                                    ->live()
                                    ->afterStateUpdated(function ($state, \Filament\Forms\Get $get, \Filament\Forms\Set $set) {
                                        $items = $get('../../items') ?? [];
                                        $subtotal = collect($items)->sum(fn($item) => (int) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0));
                                        $set('total', $subtotal + (float) ($state ?? 0));
                                    }),
                                Forms\Components\TextInput::make('total')
                                    ->prefix('Tk')
                                    ->numeric(),
                                Forms\Components\TextInput::make('created_at')
                                    ->label('Started At')
                                    ->disabled(),
                            ])->columns(2),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('total')
                    ->formatStateUsing(fn(string $state): string => 'Tk ' . number_format($state, 2)),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Started At'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('convert_to_order')
                    ->label('Convert to Order')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Order $record) {
                        $record->update(['status' => 'pending']);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListIncompleteOrders::route('/'),
            'create' => Pages\CreateIncompleteOrder::route('/create'),
            'edit' => Pages\EditIncompleteOrder::route('/{record}/edit'),
        ];
    }
}
