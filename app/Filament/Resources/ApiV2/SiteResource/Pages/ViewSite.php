<?php

namespace App\Filament\Resources\ApiV2\SiteResource\Pages;

use App\Filament\Resources\ApiV2\SiteResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSite extends ViewRecord
{
    protected static string $resource = SiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}