<?php

namespace App\Filament\Resources;

use App\Enums\InventoryStatusEnum;
use App\Enums\InventTransEnum;
use App\Filament\Resources\InventJournalTableResource\Pages;
use App\Filament\Resources\InventJournalTableResource\RelationManagers;
use App\Models\InventJournalTable;
use App\Models\InventTrans;
use App\Models\User;
use App\Models\Warehouse;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InventJournalTableResource extends Resource
{
    protected static ?string $model                 = InventJournalTable::class;
    protected static ?string $navigationIcon        = 'heroicon-o-rectangle-stack';    
    protected static ?string $navigationGroup       = 'Inventory';
    protected static ?string $navigationLabel       = 'Inbound Transactions';
    protected static ?int    $navigationSort        = 2;

    // Ubah nama title utama (plural)
    public static function getPluralLabel(): string
    {
        return 'Inbound Transaction';
    }

    // Ubah nama single (singular)
    public static function getModelLabel(): string
    {
        return 'Inbound Transaction';
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                    Section::make('Invent Journal Header')
                        ->columns(2)
                            ->schema([
                                TextInput::make('journal_code')
                                    ->required()
                                    ->maxLength(20),
                                DatePicker::make('journal_date')
                                    ->required(),
                                Select::make('warehouse_id')
                                    ->label('Warehouse')
                                    ->options(Warehouse::all()->pluck('description', 'id'))
                                    ->required(),
                                Textarea::make('description')
                                    ->required()
                                    ->maxLength(100),
                            ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('journal_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('journal_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('post_status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('posted_by')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_by')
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->post_status !== 'POSTED'),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($record) => $record->post_status !== 'POSTED'),
                Tables\Actions\Action::make('post')
                    ->label('Post Journal')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        // Insert into Invent Trans
                        foreach ($record->inventJournalLines as $line) {
                            InventTrans::create([
                                'reference_code'        => $record->journal_code,
                                'sub_reference_code'    => null,
                                'trans_date'            => $record->journal_date,
                                'trans_type'            => InventTransEnum::RECEIPT,
                                'product_id'            => $line->product_id,
                                'product_code'          => $line->product_code,
                                'qty'                   => $line->qty,
                                'wh_id'                 => $record->warehouse_id,
                                'wh_code'               => $record->warehouse_code,

                            ]);
                        }

                        // Get : Posted By
                        $userId = Filament::auth()->id();

                        // Update status : Posted
                        $record->update([
                            'post_status'   => InventoryStatusEnum::POSTED->value,
                            'posted_by'     => $userId,
                        ]);
                    })
                    ->visible(fn ($record) => $record->post_status !== 'POSTED'),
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
            RelationManagers\InventJournalTableRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventJournalTables::route('/'),
            'create' => Pages\CreateInventJournalTable::route('/create'),
            'view' => Pages\ViewInventJournalTable::route('/{record}'),
            'edit' => Pages\EditInventJournalTable::route('/{record}/edit'),
        ];
    }
}
