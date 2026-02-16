<?php

namespace App\Filament\Resources\GaleriAlbumResource\Pages;

use App\Filament\Resources\GaleriAlbumResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGaleriAlbums extends ListRecords
{
    protected static string $resource = GaleriAlbumResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Album Galeri'),
        ];
    }
}
