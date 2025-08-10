<?php

namespace App\Filament\Resources\SubscriptionBenefitResource\Pages;

use App\Filament\Resources\SubscriptionBenefitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptionBenefits extends ListRecords
{
    protected static string $resource = SubscriptionBenefitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
