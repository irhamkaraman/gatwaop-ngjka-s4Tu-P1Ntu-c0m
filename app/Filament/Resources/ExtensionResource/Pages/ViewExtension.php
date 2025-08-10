<?php

namespace App\Filament\Resources\ExtensionResource\Pages;

use App\Filament\Resources\ExtensionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Storage;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Actions\Action;

class ViewExtension extends ViewRecord
{
    protected static string $resource = ExtensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_extension')
                ->label('Download Extension')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->visible(fn() => !empty($this->record->file_path))
                ->url(fn() => Storage::url($this->record->file_path))
                ->openUrlInNewTab(),

            Actions\Action::make('download_guide')
                ->label('Download Guide')
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->visible(fn() => !empty($this->record->file_guide))
                ->url(fn() => Storage::url($this->record->file_guide))
                ->openUrlInNewTab(),

            Actions\EditAction::make()
                ->icon('heroicon-o-pencil'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Extension Information')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Extension Name')
                                    ->icon('heroicon-o-puzzle-piece')
                                    ->weight('bold'),

                                TextEntry::make('version')
                                    ->label('Version')
                                    ->badge()
                                    ->color('success'),
                            ]),

                        TextEntry::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                    ]),

                Section::make('File Information')
                    ->icon('heroicon-o-document-arrow-up')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('file_path')
                                    ->label('Extension File')
                                    ->formatStateUsing(fn($state) => $state ? basename($state) : 'No file uploaded')
                                    ->icon(fn($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                    ->color(fn($state) => $state ? 'success' : 'danger')
                                    ->suffixAction(
                                        Action::make('download_extension_file')
                                            ->icon('heroicon-o-arrow-down-tray')
                                            ->url(fn($record) => $record->file_path ? Storage::url($record->file_path) : null)
                                            ->openUrlInNewTab()
                                            ->visible(fn($record) => !empty($record->file_path))
                                    ),

                                TextEntry::make('file_guide')
                                    ->label('Installation Guide')
                                    ->formatStateUsing(fn($state) => $state ? basename($state) : 'No guide uploaded')
                                    ->icon(fn($state) => $state ? 'heroicon-o-document-text' : 'heroicon-o-document')
                                    ->color(fn($state) => $state ? 'info' : 'gray')
                                    ->suffixAction(
                                        Action::make('download_guide_file')
                                            ->icon('heroicon-o-arrow-down-tray')
                                            ->url(fn($record) => $record->file_guide ? Storage::url($record->file_guide) : null)
                                            ->openUrlInNewTab()
                                            ->visible(fn($record) => !empty($record->file_guide))
                                    ),
                            ]),
                    ]),

                Section::make('Timestamps')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Created')
                                    ->dateTime('F j, Y \\a\\t g:i A'),

                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime('F j, Y \\a\\t g:i A'),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }

    public function getTitle(): string
    {
        return $this->record->name;
    }

    public function getSubheading(): ?string
    {
        return "Version {$this->record->version} • Created " . $this->record->created_at->diffForHumans();
    }
}
