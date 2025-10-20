<?php

namespace App\Filament\Resources;

use App\Enums\InventTransEnum;
use App\Enums\SalesStatusEnum;
use App\Filament\Resources\SalesTableResource\Pages;
use App\Filament\Resources\SalesTableResource\RelationManagers;
use App\Models\InventOnHand;
use App\Models\InventTrans;
use App\Models\Product;
use App\Models\SalesTable;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SalesTableResource extends Resource
{
    protected static ?string $model = SalesTable::class;
    protected static ?string $navigationIcon    = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup   = 'Inventory';
    protected static ?string $navigationLabel   = 'Sales Order';
    protected static ?int    $navigationSort    = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Section::make('Product Information')
                 ->columns(2)
                    ->schema([
                        TextInput::make('sales_code')
                            ->label('Sales Code')
                            ->placeholder('SO-0001')
                            ->maxLength(20),

                        DatePicker::make('trans_date')
                            ->label('Transaction Date'),

                        TextInput::make('cust_name')
                            ->label('Customer Name')
                            ->placeholder('Felicia Chatrine')
                            ->maxLength(20),

                        Textarea::make('description')
                            ->placeholder('Tolong dikirim segera yaa'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sales_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('trans_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('cust_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sales_status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_by')
                    ->numeric()
                    ->sortable(),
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
                Tables\Actions\ViewAction::make()
                    ->visible(fn($record) => $record->sales_status === SalesStatusEnum::DRAFT->value),
                Tables\Actions\EditAction::make()
                    ->visible(fn($record) => $record->sales_status === SalesStatusEnum::DRAFT->value),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn($record) => $record->sales_status === SalesStatusEnum::DRAFT->value),

                Tables\Actions\Action::make('confirm')
                    ->label('Confirm SO')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        $insufficientStock = [];

                        // 1. Check Stock On Hand
                        foreach ($record->salesLine as $line) {
                            $onHand = InventOnHand::where('product_id', $line->product_id)
                                ->first();

                            // Get Product Name
                            $product = Product::find($line->product_id);

                            // Checking Available QTY
                            if (!$onHand || $onHand->available < $line->qty) {
                                $insufficientStock[] = [
                                    'product_name' => $product?->product_name ?? $line->product_code,
                                    'needed'       => $line->qty,
                                    'available'    => $onHand->available ?? 0,
                                ];
                            }
                        }

                        // 2. If insufficientStock Exist, give alert, stop process
                        if (!empty($insufficientStock)) {
                            $message = "Stok kurang:\n";
                            foreach ($insufficientStock as $item) {
                                $message .= "{$item['product_name']} (Need: {$item['needed']}, Available: {$item['available']})\n";
                            }

                            Notification::make()
                                ->title('Stok tidak cukup')
                                ->body($message)
                                ->danger()
                                ->send();

                            return; // Stop confirm
                        }

                        
                        // Insert into Invent Trans
                        foreach ($record->salesLine as $line) {
                            InventTrans::create([
                                'reference_code'        => $record->sales_code,
                                'sub_reference_code'    => null,
                                'trans_date'            => $record->trans_date,
                                'trans_type'            => InventTransEnum::RESERVE,
                                'product_id'            => $line->product_id,
                                'product_code'          => $line->product_code,
                                'qty'                   => -abs($line->qty),
                                'wh_id'                 => $line->wh_id,
                                'wh_code'               => $line->wh_code,
                            ]);
                        }

                        // Update status : Confirmed
                        $record->update([
                            'sales_status'   => SalesStatusEnum::CONFIRMED->value,
                        ]);

                    })
                ->visible(fn ($record) => $record->sales_status === SalesStatusEnum::DRAFT->value),
                
                Tables\Actions\Action::make('create_packing')
                    ->label('Packing Order')
                    ->icon('heroicon-o-archive-box')
                    ->color('primary')
                    ->form(function ($record) {

                        // Get : Sales line where qty_remaining != 0
                        $lines = $record->salesLine->filter(fn($line) => $line->qty_remaining > 0);

                        return [
                            Forms\Components\Repeater::make('lines')
                                ->label('Sales Lines')
                                ->schema([
                                    Forms\Components\Grid::make(4) 
                                        ->schema([
                                            Forms\Components\Hidden::make('sales_line_id'),

                                            Forms\Components\TextInput::make('product')
                                                ->disabled()
                                                ->dehydrated(false),

                                            Forms\Components\TextInput::make('ordered_qty')
                                                ->label('Ordered QTY')
                                                ->disabled()
                                                ->dehydrated(false),

                                            Forms\Components\TextInput::make('qty_remaining')
                                                ->label('Remaining QTY')
                                                ->disabled()
                                                ->dehydrated(false),

                                            Forms\Components\TextInput::make('packing_qty')
                                                ->label('Packed QTY')
                                                ->numeric()
                                                ->required()
                                                ->rules([
                                                    fn ($get) => function (string $attribute, $value, $fail) use ($get) {
                                                        if ($value > $get('qty_remaining')) {
                                                            $fail("Packing QTY cannot be greater than Remaining QTY.");
                                                        }
                                                    }
                                                ]),
                                        ]),
                                ])
                                ->default(
                                    $lines->map(fn($line) => [
                                        'sales_line_id' => $line->id,
                                        'product' => $line->product->product_name,
                                        'ordered_qty' => $line->qty,
                                        'qty_remaining' => $line->qty_remaining,
                                        'packing_qty' => $line->qty_remaining
                                    ])->toArray()
                                ),
                        ];
                    })
                    ->action(function (array $data, $record) {

                        foreach ($data['lines'] as $line) {

                            if ($line['packing_qty'] <= 0) {
                                continue; // skip kalau kosong
                            }

                            $salesLine = $record->salesLine->find($line['sales_line_id']);

                            // +N : release reserve
                            InventTrans::create([
                                'reference_code'     => $record->sales_code,
                                'sub_reference_code' => null,
                                'trans_date'         => now(),
                                'trans_type'         => InventTransEnum::RELEASE,
                                'product_id'         => $salesLine->product_id,
                                'product_code'       => $salesLine->product_code,
                                'qty'                => $line['packing_qty'], 
                            ]);

                            // -N : real delivery
                            InventTrans::create([
                                'reference_code'     => $record->sales_code,
                                'sub_reference_code' => null,
                                'trans_date'         => now(),
                                'trans_type'         => InventTransEnum::ISSUE,
                                'product_id'         => $salesLine->product_id,
                                'product_code'       => $salesLine->product_code,
                                'qty'                => -$line['packing_qty'], 
                            ]);

                            // Update qty remaining di SalesLine
                            $salesLine->update([
                                'qty_remaining' => $salesLine->qty_remaining - $line['packing_qty'],
                            ]);

                            $record->update([
                                'sales_status' => SalesStatusEnum::PACKED->value
                            ]);
                        }
                    })
                    ->visible(fn($record) => $record->sales_status === SalesStatusEnum::CONFIRMED->value),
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
            RelationManagers\SalesLineRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSalesTables::route('/'),
            'create' => Pages\CreateSalesTable::route('/create'),
            'view' => Pages\ViewSalesTable::route('/{record}'),
            'edit' => Pages\EditSalesTable::route('/{record}/edit'),
        ];
    }
}
