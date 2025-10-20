<?php

namespace App\Filament\Resources\InventJournalTableResource\RelationManagers;

use App\Models\Product;
use App\Models\Warehouse;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InventJournalTableRelationManager extends RelationManager
{
    protected static string $relationship = 'InventJournalLines';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('product_id')
                    ->label('Product')
                    ->options(Product::all()->pluck('product_name', 'id'))
                    ->required(),
                TextInput::make('qty')
                    ->label('QTY')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('journal_id')
            ->columns([
                Tables\Columns\TextColumn::make('journal_code'),
                Tables\Columns\TextColumn::make('journal_date'),
                Tables\Columns\TextColumn::make('product.product_name'),
                Tables\Columns\TextColumn::make('product_code'),
                Tables\Columns\TextColumn::make('qty'),
                Tables\Columns\TextColumn::make('warehouse.description'),
                Tables\Columns\TextColumn::make('warehouse_code'),

            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {

                        // Init data same as header
                        $data['journal_id']     = $this->ownerRecord->id;
                        $data['journal_code']   = $this->ownerRecord->journal_code;
                        $data['journal_date']   = $this->ownerRecord->journal_date;
                        $data['warehouse_id']   = $this->ownerRecord->warehouse_id;

                        // Get Product Code
                        $data['product_code'] = Product::where('id', $data['product_id'])->value('product_code');

                        // Get Warehouse Code 
                        $data['warehouse_code'] = Warehouse::where('id', $data['warehouse_id'])->value('wh_code');
                        
                        // Return
                        return $data;

                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
