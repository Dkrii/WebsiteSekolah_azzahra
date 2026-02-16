<?php

namespace App\Filament\Resources\SchoolProfileResource\Pages;

use App\Filament\Resources\SchoolProfileResource;
use App\Models\SchoolProfile;
use Filament\Resources\Pages\ListRecords;

class ListSchoolProfiles extends ListRecords
{
    protected static string $resource = SchoolProfileResource::class;

    public function mount(): void
    {
        $record = SchoolProfile::query()->first();

        if ($record) {
            $this->redirect(SchoolProfileResource::getUrl('edit', ['record' => $record]));
            return;
        }

        $this->redirect(SchoolProfileResource::getUrl('create'));
    }

    protected function getActions(): array
    {
        return [];
    }
}
