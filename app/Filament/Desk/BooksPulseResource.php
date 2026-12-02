<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BooksPulseResource\Pages;
use App\Models\BooksPulse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BooksPulseResource extends Resource
{
    protected static ?string $model = BooksPulse::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationLabel = 'Books';

    protected static ?string $modelLabel = 'Accounting Dashboard';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\TextInput::make('cash')->label('Cash')->numeric(),
                Forms\Components\TextInput::make('unpaid')->label('Unpaid')->numeric(),
                Forms\Components\Textarea::make('question')->label('Question')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cash')->label('Cash')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unpaid')->label('Unpaid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('question')->label('Question')->limit(40)->toggleable(),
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
