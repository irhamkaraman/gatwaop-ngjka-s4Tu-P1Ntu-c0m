<?php

namespace App\Filament\Resources\ExtensionResource\Pages;

use App\Filament\Resources\ExtensionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class EditExtension extends EditRecord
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

            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalDescription('Are you sure you want to delete this extension? This action cannot be undone and will also delete the associated files.')
                ->before(function () {
                    // Delete files when record is deleted
                    if (!empty($this->record->file_path)) {
                        Storage::delete($this->record->file_path);
                    }
                    if (!empty($this->record->file_guide)) {
                        Storage::delete($this->record->file_guide);
                    }
                }),
        ];
    }

    public function getTitle(): string
    {
        return "Edit {$this->record->name}";
    }

    public function getSubheading(): ?string
    {
        return "Version {$this->record->version} • Last updated " . $this->record->updated_at->diffForHumans();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Extension updated successfully')
            ->body('The browser extension information has been updated.');
    }
}
