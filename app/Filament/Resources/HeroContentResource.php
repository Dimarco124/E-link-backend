<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroContentResource\Pages;
use App\Filament\Resources\HeroContentResource\RelationManagers;
use App\Models\HeroContent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HeroContentResource extends Resource
{
    protected static ?string $model = HeroContent::class;

    protected static ?string $modelLabel = 'Contenu Hero (Accueil)';
    protected static ?string $pluralModelLabel = 'Contenus Accueil';
    protected static ?string $navigationLabel = 'Page d\'Accueil';
    protected static ?string $navigationGroup = 'Configuration';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contenu Principal')
                    ->schema([
                        Forms\Components\TextInput::make('title_part1')
                            ->label('Titre Partie 1 (ex: architecte de la tech)')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('title_part2')
                            ->label('Titre Partie 2 (ex: L\'avenir de la digitalisation...)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('subtitle')
                            ->label('Sous-titre / Paragraphe principal')
                            ->rows(3),
                        Forms\Components\FileUpload::make('video_path')
                            ->label('Vidéo d\'arrière-plan (Hero)')
                            ->directory('hero/videos')
                            ->acceptedFileTypes(['video/mp4', 'video/quicktime', 'video/ogg', 'video/webm'])
                            ->maxSize(51200), // 50MB
                    ])->columns(2),

                Forms\Components\Section::make('Bandeau Défilant & Statistiques')
                    ->schema([
                        Forms\Components\TextInput::make('ticker_badge')
                            ->label('Badge du bandeau (ex: E-LINK INNOVATION)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('ticker_text')
                            ->label('Texte du bandeau')
                            ->rows(2)
                            ->placeholder('Mots-clés séparés par des symboles'),
                        Forms\Components\Repeater::make('stats')
                            ->label('Statistiques clés')
                            ->relationship('stats')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->label('Valeur (ex: +5M, 100%)')
                                    ->required(),
                                Forms\Components\TextInput::make('label')
                                    ->label('Libellé (ex: Lignes de code)')
                                    ->required(),
                                Forms\Components\TextInput::make('order')
                                    ->label('Ordre')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->addActionLabel('Ajouter une statistique')
                            ->columns(3)
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ]),

                Forms\Components\Toggle::make('is_active')
                    ->label('Contenu Actif (Celui-ci sera affiché)')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_part1')
                    ->label('Titre (Partie 1)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title_part2')
                    ->label('Titre (Partie 2)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),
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
            'index' => Pages\ListHeroContents::route('/'),
            'create' => Pages\CreateHeroContent::route('/create'),
            'edit' => Pages\EditHeroContent::route('/{record}/edit'),
        ];
    }
}
