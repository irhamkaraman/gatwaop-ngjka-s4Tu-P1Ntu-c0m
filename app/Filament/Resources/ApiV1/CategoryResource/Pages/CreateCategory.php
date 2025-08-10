<?php

namespace App\Filament\Resources\ApiV1\CategoryResource\Pages;

use App\Filament\Resources\ApiV1\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;
}
