<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactLeadResource\Pages;
use App\Models\ContactLead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactLeadResource extends Resource
{
    protected static ?string $model = ContactLead::class;

    protected static ?string $modelLabel = 'Message de contact';
    protected static ?string $pluralModelLabel = 'Messages de contact';
    protected static ?string $navigationLabel = 'Messages';
    protected static ?string $navigationGroup = 'Contacts';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nom complet')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('Adresse E-mail')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('company')
                    ->label('Entreprise')
                    ->maxLength(255),
                Forms\Components\Select::make('subject')
                    ->label('Sujet')
                    ->options([
                        'cloud' => 'Cloud & DevOps',
                        'security' => 'Cybersécurité & Audit',
                        'dev' => 'Développement Logiciel',
                        'training' => 'Formation',
                        'other' => 'Autre demande',
                    ])
                    ->placeholder('Non spécifié'),
                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options([
                        'new' => 'Nouveau',
                        'in_progress' => 'En cours',
                        'completed' => 'Traité',
                        'rejected' => 'Rejeté',
                    ])
                    ->required()
                    ->default('new'),
                Forms\Components\Textarea::make('message')
                    ->label('Message complet')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company')
                    ->label('Entreprise')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label('Sujet')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cloud' => 'Cloud & DevOps',
                        'security' => 'Cybersécurité & Audit',
                        'dev' => 'Développement Logiciel',
                        'training' => 'Formation',
                        'other' => 'Autre demande',
                        default => $state,
                    })
                    ->badge()
                    ->color('info')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'danger' => 'new',
                        'warning' => 'in_progress',
                        'success' => 'completed',
                        'gray' => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Reçu le')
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
            'index' => Pages\ListContactLeads::route('/'),
            'create' => Pages\CreateContactLead::route('/create'),
            'edit' => Pages\EditContactLead::route('/{record}/edit'),
        ];
    }
}
