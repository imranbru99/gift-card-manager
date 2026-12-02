<?php

namespace App\Filament\Books;

use App\Filament\Books\GiftCardManagerPartyResource\Pages;
use App\Models\GiftCardManagerParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GiftCardManagerPartyResource extends Resource
{
    protected static ?string $model = GiftCardManagerParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Gift Card Manager';

    protected static ?string $modelLabel = 'Accounts · Gift Card Manager';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shopper_name')->label('Shopper')->required()->maxLength(180),
                Forms\Components\TextInput::make('loyalty_code')->label('Loyalty code')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\TextInput::make('preferred_aisle')->label('Preferred aisle')->required()->maxLength(180),
                Forms\Components\DatePicker::make('last_visit_on')->label('Last visit'),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shopper_name')->label('Shopper')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('loyalty_code')->label('Loyalty code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('preferred_aisle')->label('Preferred aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_visit_on')->label('Last visit')->date()->sortable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
