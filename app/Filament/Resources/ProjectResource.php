<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Support\FileUploadHelpers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Project Details';

    private static ?bool $supportsProjectLink = null;

    private static function supportsProjectLink(): bool
    {
        return static::$supportsProjectLink ??= Schema::hasColumn('project', 'project_link');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Project Information')
                    ->schema([
                        Forms\Components\Select::make('portfolio_id')
                            ->relationship('portfolio', 'portfolio_name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Portfolio Category')
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('project_title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set): void {
                                $set('slug', Str::slug($state));
                            })
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpan(2),

                        Forms\Components\Select::make('project_category')
                            ->options([
                                'image' => 'Image / Photography',
                                'video' => 'Video / Videography',
                            ])
                            ->required()
                            ->default('image')
                            ->live()
                            ->columnSpan(2),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Media')
                    ->description('Upload an image for photography projects or provide a video link for videography projects.')
                    ->schema([
                        Forms\Components\FileUpload::make('img_name')
                            ->label('Project Image')
                            ->disk('uploads')
                            ->directory('project')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->required(fn (Forms\Get $get): bool => $get('project_category') === 'image')
                            ->fetchFileInformation(FileUploadHelpers::fetchFileInformationCondition())
                            ->getUploadedFileUsing(FileUploadHelpers::getUploadedFileUsing('project'))
                            ->mutateDehydratedStateUsing(FileUploadHelpers::prependDirectoryOnDehydrate('project'))
                            ->maxSize(6144)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->visible(fn (Forms\Get $get): bool => $get('project_category') === 'image')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('video_link')
                            ->label('Video URL')
                            ->maxLength(255)
                            ->url()
                            ->required(fn (Forms\Get $get): bool => $get('project_category') === 'video')
                            ->placeholder('https://www.youtube.com/watch?v=...')
                            ->helperText('Paste a YouTube, Vimeo, or Dailymotion URL. The video will be embedded on the frontend.')
                            ->visible(fn (Forms\Get $get): bool => $get('project_category') === 'video')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('project_link')
                            ->label('External Project Link')
                            ->maxLength(255)
                            ->url()
                            ->helperText('Optional. For image projects: Google Drive album link. For video projects: YouTube/Vimeo watch page link.')
                            ->placeholder('https://drive.google.com/...')
                            ->visible(fn (): bool => static::supportsProjectLink())
                            ->dehydrated(fn (): bool => static::supportsProjectLink())
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Details')
                    ->schema([
                        Forms\Components\Textarea::make('project_details')
                            ->label('Project Description')
                            ->rows(5)
                            ->helperText('Optional description shown on the project card and detail page.')
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('project_status')
                                    ->options([
                                        'draft' => 'Draft',
                                        'published' => 'Published',
                                        'archived' => 'Archived',
                                    ])
                                    ->default('published')
                                    ->required()
                                    ->helperText('Only published projects are visible on the frontend.'),

                                Forms\Components\TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers appear first.'),
                            ]),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('img_name')
                    ->disk('uploads')
                    ->label('Image')
                    ->square()
                    ->size(60),
                Tables\Columns\TextColumn::make('portfolio.portfolio_name')
                    ->label('Portfolio')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('project_title')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('project_category')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'image' ? 'info' : 'warning')
                    ->searchable(),
                Tables\Columns\TextColumn::make('project_link')
                    ->label('Link')
                    ->url(fn (Project $record): ?string => $record->project_link)
                    ->openUrlInNewTab()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->visible(fn (): bool => static::supportsProjectLink()),
                Tables\Columns\TextColumn::make('project_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'archived' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('sort_order')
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
                Tables\Filters\SelectFilter::make('project_status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),
                Tables\Filters\SelectFilter::make('project_category')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc');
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
