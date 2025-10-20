<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventOnHandResource\Pages;
use App\Filament\Resources\InventOnHandResource\RelationManagers;
use App\Models\InventOnHand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InventOnHandResource extends Resource
{
    protected static ?string $model             = InventOnHand::class;
    protected static ?string $navigationIcon    = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup   = 'Inventory';
    protected static ?string $navigationLabel   = 'Inventory On Hand';
    protected static ?int    $navigationSort    = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('product_id')
                    ->numeric(),
                Forms\Components\TextInput::make('product_code')
                    ->maxLength(20),
                Forms\Components\TextInput::make('product_name')
                    ->maxLength(60),
                Forms\Components\TextInput::make('on_hand')
                    ->numeric(),
                Forms\Components\TextInput::make('reserved')
                    ->numeric(),
                Forms\Components\TextInput::make('available')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('product_id')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('product_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('product_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('on_hand')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reserved')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('available')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListInventOnHands::route('/'),
            'create' => Pages\CreateInventOnHand::route('/create'),
            'view' => Pages\ViewInventOnHand::route('/{record}'),
            'edit' => Pages\EditInventOnHand::route('/{record}/edit'),
        ];
    }
}
