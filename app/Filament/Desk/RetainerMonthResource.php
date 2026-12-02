<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RetainerMonthResource\Pages;
use App\Models\RetainerMonth;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetainerMonthResource extends Resource
{
    protected static ?string $model = RetainerMonth::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Retainers';

    protected static ?string $modelLabel = 'Retainer Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\TextInput::make('used')->label('Hours used')->numeric(),
                Forms\Components\TextInput::make('left')->label('Hours left')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('used')->label('Hours used')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('left')->label('Hours left')->searchable()->sortable(),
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
