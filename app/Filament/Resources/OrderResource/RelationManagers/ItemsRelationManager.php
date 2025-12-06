<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'title')
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn($state, callable $set) => $set('unit_price', \App\Models\Product::find($state)?->price ?? 0)),
                Forms\Components\TextInput::make('quantity')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->minValue(1),
                Forms\Components\TextInput::make('unit_price')
                    ->required()
                    ->numeric()
                    ->prefix('Tk')
                    ->disabled()
                    ->dehydrated(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.title')
            ->columns([
                Tables\Columns\TextColumn::make('product.title')
                    ->label('Product')
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->formatStateUsing(fn(string $state): string => 'Tk ' . number_format($state, 2))
                    ->prefix('Tk '),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->state(function ($record) {
                        return 'Tk ' . number_format($record->quantity * $record->unit_price, 2);
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->after(fn($livewire) => self::updateOrderTotal($livewire->getOwnerRecord())),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(fn($livewire) => self::updateOrderTotal($livewire->getOwnerRecord())),
                Tables\Actions\DeleteAction::make()
                    ->after(fn($livewire) => self::updateOrderTotal($livewire->getOwnerRecord())),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(fn($livewire) => self::updateOrderTotal($livewire->getOwnerRecord())),
                ]),
            ]);
    }

    protected static function updateOrderTotal(\App\Models\Order $order)
    {
        $subtotal = $order->items->sum(fn($item) => $item->quantity * $item->unit_price);
        $order->update(['total' => $subtotal + $order->shipping_cost]);
    }
}
