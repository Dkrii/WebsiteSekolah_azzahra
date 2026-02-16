<?php

namespace App\Filament\Resources\SchoolProfileResource\Pages;

use App\Filament\Resources\SchoolProfileResource;
use Filament\Resources\Pages\EditRecord;

class EditSchoolProfile extends EditRecord
{
    protected static string $resource = SchoolProfileResource::class;

    protected function getActions(): array
    {
        return [];
    }
    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
