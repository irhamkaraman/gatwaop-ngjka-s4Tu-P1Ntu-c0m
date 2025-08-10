<?php

namespace App\Filament\Resources\ApiV1\SiteResource\Pages;

use App\Filament\Resources\ApiV1\SiteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSite extends EditRecord
{
    protected static string $resource = SiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
