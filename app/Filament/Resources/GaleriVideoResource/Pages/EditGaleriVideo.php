<?php

namespace App\Filament\Resources\GaleriVideoResource\Pages;

use App\Filament\Resources\GaleriVideoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGaleriVideo extends EditRecord
{
    protected static string $resource = GaleriVideoResource::class;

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


