<?php

namespace App\Filament\Resources\PendaftaranResource\Pages;

use App\Filament\Resources\PendaftaranResource;
use Filament\Resources\Pages\EditRecord;

class EditPendaftaran extends EditRecord
{
    protected static string $resource = PendaftaranResource::class;

    protected function getActions(): array
    {
        return [];
    }
    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
