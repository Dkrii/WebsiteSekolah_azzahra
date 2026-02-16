<?php

namespace App\Filament\Resources\GaleriPhotoResource\Pages;

use App\Filament\Resources\GaleriPhotoResource;
use App\Models\GaleriAlbum;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditGaleriPhoto extends EditRecord
{
    protected static string $resource = GaleriPhotoResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['album_title'] = $this->record->album?->title;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $albumTitle = trim((string) ($data['album_title'] ?? ''));

        if ($albumTitle === '') {
            throw ValidationException::withMessages([
                'album_title' => 'Nama album wajib diisi.',
            ]);
        }

        $albumMatches = GaleriAlbum::query()
            ->whereRaw('LOWER(title) = ?', [mb_strtolower($albumTitle)])
            ->get();

        if ($albumMatches->count() > 1) {
            throw ValidationException::withMessages([
                'album_title' => 'Terdapat lebih dari satu album dengan nama ini. Silakan rapikan nama album dulu di menu Daftar Album.',
            ]);
        }

        $album = $albumMatches->first();

        if (! $album) {
            $album = GaleriAlbum::create([
                'title' => $albumTitle,
                'is_active' => true,
            ]);
        }

        $data['album_id'] = $album->id;
        unset($data['album_title']);

        return $data;
    }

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


