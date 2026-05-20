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
                Forms\Components\Select::make('portfolio_id')
                    ->relationship('portfolio', 'portfolio_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Project'),
                Forms\Components\TextInput::make('project_title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set): void {
                        $set('slug', Str::slug($state));
                    }),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('project_category')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->default('image'),
                Forms\Components\FileUpload::make('img_name')
                    ->disk('uploads')
                    ->directory('project')
                    ->visibility('public')
                    ->image()
                    ->imageEditor()
                    ->required(fn (Forms\Get $get): bool => $get('project_category') === 'image')
                    ->fetchFileInformation(FileUploadHelpers::fetchFileInformationCondition())
                    ->getUploadedFileUsing(FileUploadHelpers::getUploadedFileUsing('project'))
                    ->mutateDehydratedStateUsing(FileUploadHelpers::prependDirectoryOnDehydrate('project'))
                    ->maxSize(6144)
                    ->visible(fn (Forms\Get $get): bool => $get('project_category') === 'image'),
                Forms\Components\TextInput::make('video_link')
                    ->maxLength(255)
                    ->url()
                    ->visible(fn (Forms\Get $get): bool => $get('project_category') === 'video'),
                Forms\Components\TextInput::make('project_link')
                    ->label('Project Link')
                    ->maxLength(255)
                    ->url()
                    ->helperText('Optional external link for this project. Shown on the frontend for both image and video projects.')
                    ->visible(fn (): bool => static::supportsProjectLink())
                    ->dehydrated(fn (): bool => static::supportsProjectLink()),
                Forms\Components\Textarea::make('project_details')
                    ->rows(4)
                    ->columnSpanFull(),
                Forms\Components\Select::make('project_status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->default('published'),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('img_name')
                    ->disk('uploads')
                    ->square(),
                Tables\Columns\TextColumn::make('portfolio.portfolio_name')
                    ->label('Project')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('project_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('project_category')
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
