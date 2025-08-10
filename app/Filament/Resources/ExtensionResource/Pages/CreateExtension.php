<?php

namespace App\Filament\Resources\ExtensionResource\Pages;

use App\Filament\Resources\ExtensionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateExtension extends CreateRecord
{
    protected static string $resource = ExtensionResource::class;

    public function getTitle(): string
    {
        return 'Create New Extension';
    }

    public function getSubheading(): ?string
    {
        return 'Upload a new browser extension with installation guide';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Extension created successfully')
            ->body('The browser extension has been uploaded and is ready for distribution.');
    }
}
