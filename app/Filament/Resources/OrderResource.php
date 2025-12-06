<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status', '!=', 'incomplete');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Section::make('Order Items')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([
                                \Filament\Forms\Components\Select::make('product_id')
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
                                \Filament\Forms\Components\TextInput::make('quantity')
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
                                \Filament\Forms\Components\TextInput::make('unit_price')
                                    ->label('Unit Price')
                                    ->numeric()
                                    ->prefix('Tk')
                                    ->required()
                                    ->dehydrated()
                                    ->disabled()
                                    ->columnSpan(1),
                                \Filament\Forms\Components\TextInput::make('item_total_shipping')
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

                \Filament\Forms\Components\Group::make()
                    ->schema([
                        \Filament\Forms\Components\Section::make('Customer Details')
                            ->schema([
                                \Filament\Forms\Components\TextInput::make('customer_name')->label('Customer Name'),
                                \Filament\Forms\Components\TextInput::make('customer_phone')->label('Phone'),
                                \Filament\Forms\Components\TextInput::make('customer_email')->label('Email'),
                                \Filament\Forms\Components\Textarea::make('customer_address')->label('Address')->columnSpanFull(),
                            ])->columns(2),

                        \Filament\Forms\Components\Section::make('Payment & Shipping')
                            ->schema([
                                \Filament\Forms\Components\Select::make('delivery_area')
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
                                \Filament\Forms\Components\TextInput::make('shipping_cost')
                                    ->numeric()
                                    ->prefix('Tk')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, \Filament\Forms\Get $get, \Filament\Forms\Set $set) {
                                        $items = $get('../../items') ?? [];
                                        $subtotal = collect($items)->sum(fn($item) => (int) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0));
                                        $set('total', $subtotal + (float) ($state ?? 0));
                                    }),
                                \Filament\Forms\Components\TextInput::make('total')
                                    ->numeric()
                                    ->prefix('Tk')
                                    ->required(),
                                \Filament\Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->required(),
                            ])->columns(2),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('customer_name')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('total')
                    ->formatStateUsing(fn(string $state): string => 'Tk ' . number_format($state, 2))
                    ->sortable(),
                \Filament\Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                \Filament\Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('created_from')
                            ->label('From Date'),
                        \Filament\Forms\Components\DatePicker::make('created_until')
                            ->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('invoice')
                    ->label('Invoice')
                    ->icon('heroicon-o-printer')
                    ->url(fn(Order $record) => route('admin.orders.invoice', $record))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
