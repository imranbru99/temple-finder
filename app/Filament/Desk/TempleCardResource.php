<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TempleCardResource\Pages;
use App\Models\TempleCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TempleCardResource extends Resource
{
    protected static ?string $model = TempleCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Temples';

    protected static ?string $modelLabel = 'Temple Finder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('temple_name')->label('Temple')->required()->maxLength(180),
                Forms\Components\TextInput::make('deity')->label('Deity')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours_text')->label('Darshan hours')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Checked'),
                Forms\Components\Toggle::make('visited')->label('Visited'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('temple_name')->label('Temple')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('deity')->label('Deity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_text')->label('Darshan hours')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Checked')->date()->sortable(),
                Tables\Columns\IconColumn::make('visited')->label('Visited')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
