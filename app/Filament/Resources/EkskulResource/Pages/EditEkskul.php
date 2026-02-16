<?php

namespace App\Filament\Resources\EkskulResource\Pages;

use App\Filament\Resources\EkskulResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEkskul extends EditRecord
{
    protected static string $resource = EkskulResource::class;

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


