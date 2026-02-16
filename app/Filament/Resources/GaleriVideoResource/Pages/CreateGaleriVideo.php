<?php

namespace App\Filament\Resources\GaleriVideoResource\Pages;

use App\Filament\Resources\GaleriVideoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGaleriVideo extends CreateRecord
{
    protected static string $resource = GaleriVideoResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}


