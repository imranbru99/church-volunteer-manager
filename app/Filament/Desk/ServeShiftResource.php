<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ServeShiftResource\Pages;
use App\Models\ServeShift;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServeShiftResource extends Resource
{
    protected static ?string $model = ServeShift::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Rota';

    protected static ?string $modelLabel = 'Church Volunteer Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('volunteer')->label('Person')->required()->maxLength(180),
                Forms\Components\DatePicker::make('serves_on')->label('Sunday'),
                Forms\Components\Select::make('ministry')->label('Ministry')->options(['welcome' => 'Welcome', 'reading' => 'Reading', 'music' => 'Music', 'children' => 'Children', 'coffee' => 'Coffee'])->required(),
                Forms\Components\Toggle::make('confirmed')->label('Said yes'),
                Forms\Components\TextInput::make('slot')->label('Service time')->required()->maxLength(180),
                Forms\Components\TextInput::make('backup')->label('Backup')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('volunteer')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('serves_on')->label('Sunday')->date()->sortable(),
                Tables\Columns\TextColumn::make('ministry')->label('Ministry')->badge()->searchable(),
                Tables\Columns\IconColumn::make('confirmed')->label('Said yes')->boolean(),
                Tables\Columns\TextColumn::make('slot')->label('Service time')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('backup')->label('Backup')->searchable()->sortable(),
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
