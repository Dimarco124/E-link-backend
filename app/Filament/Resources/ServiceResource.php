<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $modelLabel = 'Service';
    protected static ?string $pluralModelLabel = 'Services';
    protected static ?string $navigationLabel = 'Expertises & Services';
    protected static ?string $navigationGroup = 'Contenu Principal';

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Générales')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre du service')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('short_desc')
                            ->label('Sous-titre court (ex: Ingénierie des SI)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('desc')
                            ->label('Résumé (Affiché dans le panneau latéral)')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('long_desc')
                            ->label('Description complète')
                            ->columnSpanFull()
                            ->rows(5),
                    ])->columns(2),

                Forms\Components\Section::make('Visuels & Éléments de liste')
                    ->schema([
                        Forms\Components\TextInput::make('icon_name')
                            ->label('Nom de l\'icône React (ex: FiCloud, FiShield)')
                            ->placeholder('FiCloud')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('image')
                            ->label('Image de fond du service')
                            ->image()
                            ->directory('services/images'),
                        Forms\Components\ColorPicker::make('color')
                            ->label('Couleur d\'accentuation'),
                        Forms\Components\Repeater::make('items')
                            ->label('Points clés du service')
                            ->relationship('items')
                            ->schema([
                                Forms\Components\TextInput::make('content')
                                    ->label('Texte du point')
                                    ->required(),
                                Forms\Components\TextInput::make('order')
                                    ->label('Ordre')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->addActionLabel('Ajouter un point clé')
                            ->columns(2)
                            ->columnSpanFull(),
                    ])->columns(3),

                Forms\Components\Section::make('Paramètres d\'affichage')
                    ->schema([
                        Forms\Components\TextInput::make('order_index')
                            ->label('Ordre d\'affichage')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Service Actif (Visible)')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('short_desc')
                    ->label('Sous-titre')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\ColorColumn::make('color')
                    ->label('Couleur'),
                Tables\Columns\TextColumn::make('order_index')
                    ->label('Ordre')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Mis à jour le')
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
