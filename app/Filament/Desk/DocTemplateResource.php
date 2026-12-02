<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DocTemplateResource\Pages;
use App\Models\DocTemplate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DocTemplateResource extends Resource
{
    protected static ?string $model = DocTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Templates';

    protected static ?string $modelLabel = 'Document Templates';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Template')->required()->maxLength(180),
                Forms\Components\TextInput::make('use')->label('Use')->required()->maxLength(180),
                Forms\Components\TextInput::make('version')->label('Version')->required()->maxLength(180),
                Forms\Components\Toggle::make('current')->label('Current'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Template')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('use')->label('Use')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('version')->label('Version')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('current')->label('Current')->boolean(),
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
