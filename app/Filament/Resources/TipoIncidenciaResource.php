<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TipoIncidenciaResource\Pages;
use App\Filament\Resources\TipoIncidenciaResource\RelationManagers;
use App\Models\TipoIncidencia;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TipoIncidenciaResource extends Resource
{
    protected static ?string $model = TipoIncidencia::class;

    protected static ?string $navigationIcon = 'heroicon-s-document-duplicate';

    protected static ?string $navigationGroup = 'Datos Incidencias';
    protected static ?string $navigationLabel = 'Tipo Incidencia';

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
            'index' => Pages\ListTipoIncidencias::route('/'),
            'create' => Pages\CreateTipoIncidencia::route('/create'),
            'edit' => Pages\EditTipoIncidencia::route('/{record}/edit'),
        ];
    }
}
