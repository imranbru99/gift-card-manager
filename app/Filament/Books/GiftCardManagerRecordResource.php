<?php

namespace App\Filament\Books;

use App\Filament\Books\GiftCardManagerRecordResource\Pages;
use App\Models\GiftCardManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GiftCardManagerRecordResource extends Resource
{
    protected static ?string $model = GiftCardManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Gift Card Manager';

    protected static ?string $modelLabel = 'Gift Card Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('counter_name')->label('Counter')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('aisle_code')->label('Aisle')->required()->maxLength(180),
                Forms\Components\TextInput::make('shelf_price')->label('Shelf price')->numeric(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('counter_name')->label('Counter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('aisle_code')->label('Aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shelf_price')->label('Shelf price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
