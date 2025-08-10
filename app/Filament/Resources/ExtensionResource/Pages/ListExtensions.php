<?php

namespace App\Filament\Resources\ExtensionResource\Pages;

use App\Filament\Resources\ExtensionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\MaxWidth;

class ListExtensions extends ListRecords
{
    protected static string $resource = ExtensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->icon('heroicon-o-plus')
                ->label('New Extension')
                ->modalWidth(MaxWidth::FourExtraLarge),
        ];
    }

    public function getTitle(): string
    {
        return 'Browser Extensions';
    }

    public function getSubheading(): ?string
    {
        return 'Manage browser extension files and installation guides for API v2';
    }
}
