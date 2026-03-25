<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyValueResource\Pages;
use App\Filament\Resources\CompanyValueResource\RelationManagers;
use App\Models\CompanyValue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyValueResource extends Resource
{
    protected static ?string $model = CompanyValue::class;

    protected static ?string $modelLabel = 'Valeur Fondatrice';
    protected static ?string $pluralModelLabel = 'Valeurs Fondatrices';
    protected static ?string $navigationLabel = 'Nos Valeurs';
    protected static ?string $navigationGroup = 'L\'Entreprise';

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('num')
                    ->label('Numéro (ex: 01)')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('icon_name')
                    ->label('Nom de l\'icône React (ex: FiZap, FiCpu)')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('desc')
                    ->label('Description')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('order_index')
                    ->label('Ordre d\'affichage')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('num')
                    ->searchable(),
                Tables\Columns\TextColumn::make('icon_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_index')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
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
            'index' => Pages\ListCompanyValues::route('/'),
            'create' => Pages\CreateCompanyValue::route('/create'),
            'edit' => Pages\EditCompanyValue::route('/{record}/edit'),
        ];
    }
}
