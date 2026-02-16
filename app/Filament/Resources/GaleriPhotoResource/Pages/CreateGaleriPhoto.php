<?php

namespace App\Filament\Resources\GaleriPhotoResource\Pages;

use App\Filament\Resources\GaleriPhotoResource;
use App\Models\GaleriAlbum;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateGaleriPhoto extends CreateRecord
{
    protected static string $resource = GaleriPhotoResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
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

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}


