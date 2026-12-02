<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TripPlanResource\Pages;
use App\Models\TripPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TripPlanResource extends Resource
{
    protected static ?string $model = TripPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'Trips';

    protected static ?string $modelLabel = 'Travel Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('trip')->label('Trip')->required()->maxLength(180),
                Forms\Components\DatePicker::make('start_on')->label('Start'),
                Forms\Components\DatePicker::make('end_on')->label('End'),
                Forms\Components\TextInput::make('base')->label('Base')->required()->maxLength(180),
                Forms\Components\TextInput::make('missing')->label('Still need')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('trip')->label('Trip')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('start_on')->label('Start')->date()->sortable(),
                Tables\Columns\TextColumn::make('end_on')->label('End')->date()->sortable(),
                Tables\Columns\TextColumn::make('base')->label('Base')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('missing')->label('Still need')->searchable()->sortable(),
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
