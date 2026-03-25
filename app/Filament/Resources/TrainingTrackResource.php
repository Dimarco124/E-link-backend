<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TrainingTrackResource\Pages;
use App\Filament\Resources\TrainingTrackResource\RelationManagers;
use App\Models\TrainingTrack;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TrainingTrackResource extends Resource
{
    protected static ?string $model = TrainingTrack::class;

    protected static ?string $modelLabel = 'Formation';
    protected static ?string $pluralModelLabel = 'Formations';
    protected static ?string $navigationLabel = 'Formations';
    protected static ?string $navigationGroup = 'Contenu Principal';

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la Formation')
                    ->schema([
                        Forms\Components\TextInput::make('badge')
                            ->label('Badge (ex: Populaire)')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('title')
                            ->label('Titre de la formation')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Description complète')
                            ->columnSpanFull()
                            ->rows(4),
                        Forms\Components\TextInput::make('target_audience')
                            ->label('Public cible (ex: Particuliers, Entreprises)')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Programme (Curriculum)')
                    ->schema([
                        Forms\Components\Repeater::make('modules')
                            ->label('Modules de formation')
                            ->relationship('modules')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre du module')
                                    ->required(),
                                Forms\Components\TextInput::make('detail')
                                    ->label('Détails (ex: Temps, description courte)')
                                    ->required(),
                                Forms\Components\TextInput::make('order')
                                    ->label('Ordre')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->addActionLabel('Ajouter un module')
                            ->columns(3)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Médias & Paramètres')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Image de présentation')
                            ->image()
                            ->directory('training/images'),
                        Forms\Components\FileUpload::make('video')
                            ->label('Vidéo de formation')
                            ->directory('training/videos')
                            ->acceptedFileTypes(['video/mp4', 'video/quicktime', 'video/ogg', 'video/webm'])
                            ->maxSize(102400),
                        Forms\Components\TextInput::make('order_index')
                            ->label('Ordre d\'affichage')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Formation Active')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('badge')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('target_audience')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('video')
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
            'index' => Pages\ListTrainingTracks::route('/'),
            'create' => Pages\CreateTrainingTrack::route('/create'),
            'edit' => Pages\EditTrainingTrack::route('/{record}/edit'),
        ];
    }
}
