<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientTestinomialResource\Pages;
use App\Filament\Resources\ClientTestinomialResource\RelationManagers;
use App\Filament\Support\FileUploadHelpers;
use App\Models\ClientTestinomial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClientTestinomialResource extends Resource
{
    protected static ?string $model = ClientTestinomial::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('client_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('client_image')
                    ->disk('uploads')
                    ->directory('client')
                    ->visibility('public')
                    ->image()
                    ->fetchFileInformation(FileUploadHelpers::fetchFileInformationCondition())
                    ->getUploadedFileUsing(FileUploadHelpers::getUploadedFileUsing('client'))
                    ->mutateDehydratedStateUsing(FileUploadHelpers::prependDirectoryOnDehydrate('client')),
                Forms\Components\TextInput::make('client_degisnation')
                    ->maxLength(255),
                Forms\Components\Textarea::make('client_say')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client_name')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('client_image')
                    ->disk('uploads')
                    ->getStateUsing(fn (ClientTestinomial $record): ?string => blank($record->client_image) ? null : (str_contains($record->client_image, '/') ? $record->client_image : 'client/' . $record->client_image)),
                Tables\Columns\TextColumn::make('client_degisnation')
                    ->searchable(),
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
            'index' => Pages\ListClientTestinomials::route('/'),
            'create' => Pages\CreateClientTestinomial::route('/create'),
            'edit' => Pages\EditClientTestinomial::route('/{record}/edit'),
        ];
    }
}
