<?php

namespace App\Filament\Resources\EkskulResource\Pages;

use App\Filament\Resources\EkskulResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEkskuls extends ListRecords
{
    protected static string $resource = EkskulResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Ekskul'),
        ];
    }
}

