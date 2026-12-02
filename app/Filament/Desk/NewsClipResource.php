<?php

namespace App\Filament\Desk;

use App\Filament\Desk\NewsClipResource\Pages;
use App\Models\NewsClip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NewsClipResource extends Resource
{
    protected static ?string $model = NewsClip::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Brief';

    protected static ?string $modelLabel = 'Islamic News Reader';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('headline')->label('Headline')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
                Forms\Components\TextInput::make('region_name')->label('Region')->required()->maxLength(180),
                Forms\Components\DatePicker::make('filed_on')->label('Filed'),
                Forms\Components\Toggle::make('scholar_note')->label('Scholar commented'),
                Forms\Components\Select::make('topic')->label('Topic')->options(['relief' => 'Relief', 'worship' => 'Worship', 'community' => 'Community', 'world' => 'World'])->required(),
                Forms\Components\Textarea::make('clip')->label('What you will remember')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('headline')->label('Headline')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('region_name')->label('Region')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('filed_on')->label('Filed')->date()->sortable(),
                Tables\Columns\IconColumn::make('scholar_note')->label('Scholar commented')->boolean(),
                Tables\Columns\TextColumn::make('topic')->label('Topic')->badge()->searchable(),
                Tables\Columns\TextColumn::make('clip')->label('What you will remember')->limit(40)->toggleable(),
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
