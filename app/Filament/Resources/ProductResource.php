<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Section::make()
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('title')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(string $operation, $state, \Filament\Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                        \Filament\Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        \Filament\Forms\Components\Select::make('category_id')
                            ->relationship('category', 'title')
                            ->createOptionForm([
                                \Filament\Forms\Components\TextInput::make('title')
                                    ->required(),
                                \Filament\Forms\Components\TextInput::make('slug')
                                    ->required(),
                            ]),
                        \Filament\Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('Tk'),
                        \Filament\Forms\Components\TextInput::make('shipping_inside')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->label('Shipping (Inside Dhaka) per unit'),
                        \Filament\Forms\Components\TextInput::make('shipping_outside')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->label('Shipping (Outside Dhaka) per unit'),
                        \Filament\Forms\Components\RichEditor::make('description')
                            ->columnSpanFull(),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->required(),
                    ])->columnSpan(2),
                \Filament\Forms\Components\Section::make()
                    ->schema([
                        \Filament\Forms\Components\FileUpload::make('image_url')
                            ->image()
                            ->directory('products')
                            ->disk('public')
                            ->preserveFilenames(),
                    ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('image_url'),
                \Filament\Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('price')
                    ->formatStateUsing(fn(string $state): string => 'Tk ' . number_format($state, 2))
                    ->sortable(),
                \Filament\Tables\Columns\ToggleColumn::make('is_active'),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
