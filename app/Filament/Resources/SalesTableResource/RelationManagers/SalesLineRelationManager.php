<?php

namespace App\Filament\Resources\SalesTableResource\RelationManagers;

use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SalesLineRelationManager extends RelationManager
{
    protected static string $relationship = 'salesLine';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(1)
                ->schema([
                    Select::make('product_id')
                        ->label('Product')
                        ->options(Product::all()->pluck('product_name', 'id'))
                        ->searchable(),
                    TextInput::make('qty')
                        ->label('QTY')
                        ->numeric(),  
                ])
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sales_code')
            ->columns([
                Tables\Columns\TextColumn::make('sales_code'),
                Tables\Columns\TextColumn::make('product.product_name'),
                Tables\Columns\TextColumn::make('product_code'),
                Tables\Columns\TextColumn::make('qty'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {

                        // Init data same as header
                        $data['sales_id']     = $this->ownerRecord->id;
                        $data['sales_code']   = $this->ownerRecord->sales_code;

                        // Get Product Code
                        $data['product_code'] = Product::where('id', $data['product_id'])->value('product_code');

                        // Get Qty Remaining
                        $data['qty_remaining'] = $data['qty'];
                        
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
