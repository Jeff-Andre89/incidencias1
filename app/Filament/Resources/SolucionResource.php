<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SolucionResource\Pages;
use App\Filament\Resources\SolucionResource\RelationManagers;
use App\Models\Solucion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SolucionResource extends Resource
{
    protected static ?string $model = Solucion::class;

    protected static ?string $navigationIcon = 'heroicon-s-clipboard-document-check';

    protected static ?string $navigationGroup = 'Datos Incidencias';
    protected static ?string $navigationLabel = 'Solucion';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(150),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSolucions::route('/'),
            'create' => Pages\CreateSolucion::route('/create'),
            'edit' => Pages\EditSolucion::route('/{record}/edit'),
        ];
    }
}
