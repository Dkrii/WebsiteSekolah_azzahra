<?php

namespace App\Filament\Resources\EducationFeeResource\Pages;

use App\Filament\Resources\EducationFeeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEducationFee extends CreateRecord
{
    protected static string $resource = EducationFeeResource::class;

    protected static bool $canCreateAnother = false;
    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}


