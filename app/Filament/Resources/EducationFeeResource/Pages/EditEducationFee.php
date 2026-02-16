<?php

namespace App\Filament\Resources\EducationFeeResource\Pages;

use App\Filament\Resources\EducationFeeResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEducationFee extends EditRecord
{
    protected static string $resource = EducationFeeResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('Hapus')->successRedirectUrl(static::$resource::getUrl('index')),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}


