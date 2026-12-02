<?php

namespace App\Filament\Desk;

use App\Filament\Desk\KarunaSitResource\Pages;
use App\Models\KarunaSit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KarunaSitResource extends Resource
{
    protected static ?string $model = KarunaSit::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Practice';

    protected static ?string $modelLabel = 'Compassion Practice';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('practice_name')->label('Practice')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sat_on')->label('Date'),
                Forms\Components\TextInput::make('held_who')->label('Held in mind')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('metta')->label('Included yourself'),
                Forms\Components\TextInput::make('place_name')->label('Place')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('practice_name')->label('Practice')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sat_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('held_who')->label('Held in mind')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('metta')->label('Included yourself')->boolean(),
                Tables\Columns\TextColumn::make('place_name')->label('Place')->searchable()->sortable(),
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
