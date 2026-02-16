<?php

namespace App\Filament\Resources\PendaftaranResource\Pages;

use App\Filament\Resources\PendaftaranResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPendaftarans extends ListRecords
{
    protected static string $resource = PendaftaranResource::class;

    protected function getActions(): array
    {
        return [
            Actions\Action::make('export_csv')
                ->label('Export CSV')
                ->icon('heroicon-o-document-download')
                ->url(route('admin.pendaftaran.export', ['format' => 'csv']))
                ->visible(fn (): bool => auth()->user()?->can('ppdb.export') ?? false)
                ->openUrlInNewTab(),
            Actions\Action::make('export_docx')
                ->label('Export DOCX')
                ->icon('heroicon-o-document-text')
                ->url(route('admin.pendaftaran.export', ['format' => 'docx']))
                ->visible(fn (): bool => auth()->user()?->can('ppdb.export') ?? false)
                ->openUrlInNewTab(),
        ];
    }
}
