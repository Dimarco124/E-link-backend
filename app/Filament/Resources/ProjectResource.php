<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $modelLabel = 'Réalisation';
    protected static ?string $pluralModelLabel = 'Réalisations';
    protected static ?string $navigationLabel = 'Réalisations';
    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations Globales')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre du projet')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Lien URL (Slug)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('client')
                            ->label('Client')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('category')
                            ->label('Catégorie (ex: Cloud, Web, IA)')
                            ->datalist(Project::distinct()->pluck('category')->filter()->toArray())
                            ->maxLength(255),
                        Forms\Components\TextInput::make('year')
                            ->label('Année')
                            ->maxLength(4),
                    ])->columns(2),

                Forms\Components\Section::make('Détails du projet')
                    ->schema([
                        Forms\Components\Textarea::make('excerpt')
                            ->label('Aperçu court (Overview)')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('challenge')
                            ->label('Le Défi (Challenge du client)')
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('solution')
                            ->label('Notre Solution')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Résultats & Technologies')
                    ->schema([
                        Forms\Components\TagsInput::make('technologies')
                            ->label('Technologies utilisées')
                            ->placeholder('Ajouter une technologie (ex: React, AWS)')
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('results')
                            ->label('Résultats clés')
                            ->placeholder('Ajouter un résultat (ex: ROI de +40%)')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Médias & Visibilité')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Image Principale / Couverture vidéo')
                            ->image()
                            ->directory('projects/images'),
                        Forms\Components\FileUpload::make('video')
                            ->label('Vidéo du projet')
                            ->directory('projects/videos')
                            ->acceptedFileTypes(['video/mp4', 'video/quicktime', 'video/ogg', 'video/webm'])
                            ->maxSize(102400), // 100MB
                        Forms\Components\TextInput::make('order_index')
                            ->label('Ordre d\'affichage')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Projet Actif (Visible)')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('client')
                    ->label('Client')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->label('Année')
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
