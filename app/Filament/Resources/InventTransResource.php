<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventTransResource\Pages;
use App\Filament\Resources\InventTransResource\RelationManagers;
use App\Models\InventTrans;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InventTransResource extends Resource
{
    protected static ?string $model              = InventTrans::class;
    protected static ?string $navigationIcon    = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup   = 'Inventory';
    protected static ?string $navigationLabel   = 'Inventory Transactions';
    protected static ?int    $navigationSort    = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub_reference_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('trans_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('trans_type')
                    ->sortable(),
                Tables\Columns\TextColumn::make('product.product_name')
                    ->label('Product Name')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('product_code')
                    ->toggleable()
                    ->toggledHiddenByDefault()
                    ->searchable(),
                Tables\Columns\TextColumn::make('qty')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('warehouse.description')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('wh_code')  
                    ->label('Warehouse Code')
                    ->toggleable()
                    ->toggledHiddenByDefault()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListInventTrans::route('/'),
            'create' => Pages\CreateInventTrans::route('/create'),
            'view' => Pages\ViewInventTrans::route('/{record}'),
            'edit' => Pages\EditInventTrans::route('/{record}/edit'),
        ];
    }
}
