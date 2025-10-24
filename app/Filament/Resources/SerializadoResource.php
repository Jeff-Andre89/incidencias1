<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SerializadoResource\Pages;
use App\Filament\Resources\SerializadoResource\RelationManagers;
use App\Models\Material;
use App\Models\Serializado;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SerializadoResource extends Resource
{
    protected static ?string $model = Serializado::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Materiales';
    protected static ?string $navigationLabel = 'Equipos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('serie')
                    ->required()
                    ->maxLength(100),
                Forms\Components\DateTimePicker::make('fecha')
                    ->required(),
                Forms\Components\Select::make('estado')
                    ->options([
                        'bodega' => 'bodega',
                        'instalado' => 'instalado',
                        'dañado' => 'dañado',
                        'devuelto' => 'devuelto',
                        'vendido' => 'vendido',
                    ])
                    ->required(),
                Forms\Components\Select::make('material_id')
                    ->options(Material::all()->where('tipo', 'Serializado')->pluck('nombre', 'id'))
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('serie')
                    ->searchable(),
                Tables\Columns\TextColumn::make('fecha')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('estado'),
                Tables\Columns\TextColumn::make('material.id')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListSerializados::route('/'),
            'create' => Pages\CreateSerializado::route('/create'),
            'edit' => Pages\EditSerializado::route('/{record}/edit'),
        ];
    }
}
