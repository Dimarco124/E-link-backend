<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Filament\Resources\BlogPostResource\RelationManagers;
use App\Models\BlogPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static ?string $modelLabel = 'Article';
    protected static ?string $pluralModelLabel = 'Articles de Blog';
    protected static ?string $navigationLabel = 'Blog & Actualités';
    protected static ?string $navigationGroup = 'Contenu Principal';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de l\'Article')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre de l\'article')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Lien URL (Slug)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('category')
                            ->label('Catégorie (ex: Cloud, Sécurité)')
                            ->datalist(BlogPost::distinct()->pluck('category')->filter()->toArray())
                            ->maxLength(255),
                        Forms\Components\TextInput::make('read_time')
                            ->label('Temps de lecture')
                            ->placeholder('ex: 5 min')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Auteur')
                    ->schema([
                        Forms\Components\TextInput::make('author_details.name')
                            ->label('Nom de l\'auteur')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('author_details.role')
                            ->label('Rôle (ex: Lead SecOps)')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('author_details.avatar')
                            ->label('Avatar / Photo de l\'auteur')
                            ->image()
                            ->directory('blog/avatars'),
                    ])->columns(3),

                Forms\Components\Section::make('Contenu Principal')
                    ->schema([
                        Forms\Components\Textarea::make('excerpt')
                            ->label('Aperçu court (Excerpt)')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('content')
                            ->label('Contenu complet')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Paramètres & Publication')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Image de couverture')
                            ->image()
                            ->directory('blog/images'),
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Mettre en avant (Featured)')
                            ->default(false),
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publié (Visible)')
                            ->default(true),
                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Date de publication')
                            ->default(now()),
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
                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('author_details.name')
                    ->label('Auteur')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('En avant'),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->label('Publié'),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Date de pub.')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dernière modif.')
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
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }
}
