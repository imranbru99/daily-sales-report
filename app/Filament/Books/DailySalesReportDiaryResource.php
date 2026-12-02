<?php

namespace App\Filament\Books;

use App\Filament\Books\DailySalesReportDiaryResource\Pages;
use App\Models\DailySalesReportDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DailySalesReportDiaryResource extends Resource
{
    protected static ?string $model = DailySalesReportDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Amberlane';

    protected static ?string $modelLabel = 'Diary · Amberlane';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('entry_title')->label('Entry')->required()->maxLength(180),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
                Forms\Components\Toggle::make('closed_flag')->label('Closed'),
                Forms\Components\TextInput::make('attachment_ref')->label('File reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
                Forms\Components\Toggle::make('public_flag')->label('Visible to the team'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_title')->label('Entry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
                Tables\Columns\IconColumn::make('closed_flag')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('attachment_ref')->label('File reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cost_impact')->label('Cost impact')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('public_flag')->label('Visible to the team')->boolean(),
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
