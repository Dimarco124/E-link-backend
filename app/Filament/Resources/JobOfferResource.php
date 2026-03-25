<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobOfferResource\Pages;
use App\Models\JobOffer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JobOfferResource extends Resource
{
    protected static ?string $model = JobOffer::class;

    protected static ?string $modelLabel = 'Offre d\'emploi';
    protected static ?string $pluralModelLabel = 'Offres d\'emploi';
    protected static ?string $navigationLabel = 'Offres d\'emploi';
    protected static ?string $navigationGroup = 'Carrières';

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre du poste')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('department')
                    ->label('Département (ex: Développement, RH)')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('location')
                    ->label('Lieu')
                    ->required()
                    ->maxLength(255)
                    ->default('Abidjan'),
                Forms\Components\RichEditor::make('description')
                    ->label('Description du poste')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('requirements')
                    ->label('Prérequis & Compétences')
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Offre Active (Publiée)')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('department')
                    ->label('Département')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lieu')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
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
            'index' => Pages\ListJobOffers::route('/'),
            'create' => Pages\CreateJobOffer::route('/create'),
            'edit' => Pages\EditJobOffer::route('/{record}/edit'),
        ];
    }
}
