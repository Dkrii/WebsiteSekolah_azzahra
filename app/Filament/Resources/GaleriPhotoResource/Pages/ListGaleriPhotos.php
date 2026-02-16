<?php

namespace App\Filament\Resources\GaleriPhotoResource\Pages;

use App\Filament\Resources\GaleriPhotoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGaleriPhotos extends ListRecords
{
    protected static string $resource = GaleriPhotoResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Foto'),
        ];
    }
}
