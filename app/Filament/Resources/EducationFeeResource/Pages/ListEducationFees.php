<?php

namespace App\Filament\Resources\EducationFeeResource\Pages;

use App\Filament\Resources\EducationFeeResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEducationFees extends ListRecords
{
    protected static string $resource = EducationFeeResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Gelombang'),
        ];
    }
}
