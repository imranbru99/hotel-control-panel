<?php

namespace App\Filament\Books;

use App\Filament\Books\HotelControlPanelRecordResource\Pages;
use App\Models\HotelControlPanelRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HotelControlPanelRecordResource extends Resource
{
    protected static ?string $model = HotelControlPanelRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Hotel Control Panel';

    protected static ?string $modelLabel = 'Hotel Control Panel';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('folio_no')->label('Folio')->required()->maxLength(180),
                Forms\Components\TextInput::make('room_code')->label('Room')->required()->maxLength(180),
                Forms\Components\Toggle::make('checked_in')->label('Checked in'),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('folio_no')->label('Folio')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('room_code')->label('Room')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('checked_in')->label('Checked in')->boolean(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
