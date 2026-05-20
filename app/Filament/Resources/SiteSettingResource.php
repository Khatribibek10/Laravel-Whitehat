<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Filament\Support\FileUploadHelpers;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $pluralModelLabel = 'Site Settings';

    protected static ?string $modelLabel = 'Site Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('site_logo')
                            ->disk('uploads')
                            ->directory('settings')
                            ->visibility('public')
                            ->image()
                            ->fetchFileInformation(FileUploadHelpers::fetchFileInformationCondition())
                            ->getUploadedFileUsing(FileUploadHelpers::getUploadedFileUsing('settings'))
                            ->mutateDehydratedStateUsing(FileUploadHelpers::prependDirectoryOnDehydrate('settings'))
                            ->label('Site Logo'),
                        Forms\Components\FileUpload::make('about_page_image')
                            ->disk('uploads')
                            ->directory('settings')
                            ->visibility('public')
                            ->image()
                            ->fetchFileInformation(FileUploadHelpers::fetchFileInformationCondition())
                            ->getUploadedFileUsing(FileUploadHelpers::getUploadedFileUsing('settings'))
                            ->mutateDehydratedStateUsing(FileUploadHelpers::prependDirectoryOnDehydrate('settings'))
                            ->label('About Page Image'),
                        Forms\Components\FileUpload::make('work_banner_image')
                            ->disk('uploads')
                            ->directory('settings')
                            ->visibility('public')
                            ->image()
                            ->fetchFileInformation(FileUploadHelpers::fetchFileInformationCondition())
                            ->getUploadedFileUsing(FileUploadHelpers::getUploadedFileUsing('settings'))
                            ->mutateDehydratedStateUsing(FileUploadHelpers::prependDirectoryOnDehydrate('settings'))
                            ->label('Work Banner Image'),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Contact')
                    ->schema([
                        Forms\Components\TextInput::make('location')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('contact_email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('contact_phone')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Homepage Stats')
                    ->schema([
                        Forms\Components\TextInput::make('working_teams_count')
                            ->numeric(),
                        Forms\Components\TextInput::make('completed_projects_count')
                            ->numeric(),
                        Forms\Components\TextInput::make('happy_clients_count')
                            ->numeric(),
                        Forms\Components\TextInput::make('total_portfolio_count')
                            ->numeric(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('site_logo')
                    ->disk('uploads'),
                Tables\Columns\TextColumn::make('site_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location')
                    ->limit(40),
                Tables\Columns\TextColumn::make('contact_email')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
