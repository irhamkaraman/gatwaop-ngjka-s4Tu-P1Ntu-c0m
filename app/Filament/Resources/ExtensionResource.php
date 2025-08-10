<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExtensionResource\Pages;
use App\Filament\Resources\ExtensionResource\RelationManagers;
use App\Models\Extension;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\Action;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Facades\Storage;

class ExtensionResource extends Resource
{
    protected static ?string $model = Extension::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    protected static ?string $navigationLabel = 'Extensions';

    protected static ?string $modelLabel = 'Extension';

    protected static ?string $pluralModelLabel = 'Extensions';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Extension Information')
                    ->description('Basic information about the browser extension')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Extension Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g., Satu Pintu Browser Extension')
                                    ->helperText('The display name of the extension'),

                                Forms\Components\TextInput::make('version')
                                    ->label('Version')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g., 1.0.0, 1.x, 1.x.x')
                                    ->helperText('Semantic version number or pattern')
                                    ->regex('/^\d+(\.\d+|\.\x{1})?(\.\d+|\.\x{1})?$/')
                                    ->validationMessages([
                                        'regex' => 'Version must be in format x, x.y or x.y.z (e.g., 1, 1.x, 1.0.x)'
                                    ]),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->required()
                            ->maxLength(1000)
                            ->rows(3)
                            ->placeholder('Describe what this extension does...')
                            ->helperText('Brief description of the extension functionality'),
                    ]),

                Section::make('File Management')
                    ->description('Upload and manage extension files')
                    ->icon('heroicon-o-document-arrow-up')
                    ->schema([
                        Forms\Components\FileUpload::make('file_path')
                            ->label('Extension File')
                            ->required()
                            ->acceptedFileTypes([
                                'application/zip',
                                'application/x-chrome-extension',
                                'application/x-zip-compressed'
                            ])
                            ->maxSize(50 * 1024) // 50MB
                            ->directory('extensions')
                            ->preserveFilenames()
                            ->helperText('Upload the extension file (.zip or .crx format, max 50MB)')
                            ->downloadable()
                            ->openable(),

                        Forms\Components\FileUpload::make('file_guide')
                            ->label('Installation Guide')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10 * 1024) // 10MB
                            ->directory('extension-guides')
                            ->preserveFilenames()
                            ->helperText('Upload installation guide (PDF format only, max 10MB)')
                            ->downloadable()
                            ->openable(),
                    ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Extension Name')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->icon('heroicon-o-puzzle-piece'),

                Tables\Columns\TextColumn::make('version')
                    ->label('Version')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),

                Tables\Columns\IconColumn::make('file_path')
                    ->label('Extension File')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->getStateUsing(fn($record) => !empty($record->file_path)),

                Tables\Columns\IconColumn::make('file_guide')
                    ->label('Guide File')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-document')
                    ->trueColor('info')
                    ->falseColor('gray')
                    ->getStateUsing(fn($record) => !empty($record->file_guide)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('has_files')
                    ->label('Has All Files')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('file_path')->whereNotNull('file_guide')),

                Tables\Filters\Filter::make('missing_files')
                    ->label('Missing Files')
                    ->query(fn(Builder $query): Builder => $query->where(function ($q) {
                        $q->whereNull('file_path')->orWhereNull('file_guide');
                    })),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->icon('heroicon-o-eye'),

                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil'),

                Action::make('download_extension')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->visible(fn($record) => !empty($record->file_path))
                    ->url(fn($record) => Storage::url($record->file_path))
                    ->openUrlInNewTab(),

                Action::make('download_guide')
                    ->label('Guide')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->visible(fn($record) => !empty($record->file_guide))
                    ->url(fn($record) => Storage::url($record->file_guide))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->icon('heroicon-o-plus'),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListExtensions::route('/'),
            'create' => Pages\CreateExtension::route('/create'),
            'view' => Pages\ViewExtension::route('/{record}'),
            'edit' => Pages\EditExtension::route('/{record}/edit'),
        ];
    }
}
