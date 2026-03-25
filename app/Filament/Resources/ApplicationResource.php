<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $modelLabel = 'Candidature';
    protected static ?string $pluralModelLabel = 'Candidatures';
    protected static ?string $navigationLabel = 'Candidatures';
    protected static ?string $navigationGroup = 'Carrières';

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('job_offer_id')
                    ->label('Offre d\'emploi liée')
                    ->relationship('jobOffer', 'title')
                    ->placeholder('Candidature spontanée')
                    ->nullable(),
                Forms\Components\TextInput::make('position_sought')
                    ->label('Poste souhaité (Spontanée)')
                    ->placeholder('Ex: Développeur UX')
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->label('Nom du candidat')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('Adresse E-mail')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->label('Téléphone')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('cv_path')
                    ->label('Curriculum Vitae (PDF)')
                    ->directory('applications/cvs')
                    // CareerController stores CVs on the `local` disk for privacy.
                    // This ensures Filament can still find and manage uploaded files.
                    ->disk('local')
                    ->acceptedFileTypes(['application/pdf'])
                    ->required(),
                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'reviewed' => 'Consultée',
                        'interview' => 'En entretien',
                        'rejected' => 'Refusée',
                        'hired' => 'Embauché(e)',
                    ])
                    ->default('pending')
                    ->required(),
                Forms\Components\Textarea::make('message')
                    ->label('Lettre de motivation / Message')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('cv_path')
                    ->label('CV')
                    ->formatStateUsing(fn (?string $state): string => $state ? 'Voir PDF' : '—')
                    ->url(fn (Application $record): ?string => $record->cv_path ? route('admin.application.cv', ['application' => $record->id]) : null)
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('jobOffer.title')
                    ->label('Offre / Poste')
                    ->description(fn (Application $record): ?string => $record->jobOffer ? null : $record->position_sought)
                    ->placeholder('Candidature Spontanée')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Candidat')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'reviewed' => 'Consultée',
                        'interview' => 'En entretien',
                        'rejected' => 'Refusée',
                        'hired' => 'Embauché(e)',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'reviewed' => 'info',
                        'interview' => 'warning',
                        'rejected' => 'danger',
                        'hired' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}
