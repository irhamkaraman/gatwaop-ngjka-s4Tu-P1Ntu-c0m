<?php

namespace App\Filament\Resources\CommunitySettingResource\Pages;

use App\Filament\Resources\CommunitySettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCommunitySettings extends ListRecords
{
    protected static string $resource = CommunitySettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
