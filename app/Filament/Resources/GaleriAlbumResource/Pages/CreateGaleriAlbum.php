<?php

namespace App\Filament\Resources\GaleriAlbumResource\Pages;

use App\Filament\Resources\GaleriAlbumResource;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\CreateRecord;

class CreateGaleriAlbum extends CreateRecord
{
    protected static string $resource = GaleriAlbumResource::class;

    protected static bool $canCreateAnother = false;

    /**
     * @var array<int, string>
     */
    protected array $pendingPhotoFiles = [];

    /**
     * @var array<int, array<string, mixed>>
     */
    protected array $pendingPhotoEntries = [];

    /**
     * @var array<int, array<string, mixed>>
     */
    protected array $pendingVideoEntries = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->pendingPhotoFiles = collect($data['photo_files'] ?? [])
            ->filter(fn ($path) => filled($path))
            ->values()
            ->all();

        $this->pendingPhotoEntries = collect($data['photo_entries'] ?? [])
            ->filter(fn (array $entry) => filled($entry['photo_url'] ?? null))
            ->map(function (array $entry, int $index): array {
                return [
                    'photo_url' => (string) $entry['photo_url'],
                    'caption' => filled($entry['caption'] ?? null) ? trim((string) $entry['caption']) : null,
                    'sort_order' => (int) ($entry['sort_order'] ?? $index),
                ];
            })
            ->values()
            ->all();

        $this->pendingVideoEntries = collect($data['video_entries'] ?? [])
            ->filter(fn (array $entry) => filled($entry['video_url'] ?? null))
            ->map(function (array $entry, int $index): array {
                return [
                    'video_url' => trim((string) $entry['video_url']),
                    'title' => filled($entry['title'] ?? null) ? trim((string) $entry['title']) : null,
                    'sort_order' => (int) ($entry['sort_order'] ?? $index),
                    'is_active' => (bool) ($entry['is_active'] ?? true),
                ];
            })
            ->values()
            ->all();

        unset($data['photo_files'], $data['photo_entries'], $data['video_entries']);

        return $data;
    }

    protected function afterCreate(): void
    {
        DB::transaction(function (): void {
            $album = $this->record;

            $nextPhotoSort = (int) ($album->photos()->max('sort_order') ?? -1);
            foreach ($this->pendingPhotoEntries as $entry) {
                $createdPhoto = $album->photos()->create([
                    'photo_url' => $entry['photo_url'],
                    'caption' => $entry['caption'],
                    'sort_order' => $entry['sort_order'],
                ]);

                $nextPhotoSort = max($nextPhotoSort, (int) $createdPhoto->sort_order);
            }

            foreach ($this->pendingPhotoFiles as $photoPath) {
                $nextPhotoSort++;

                $album->photos()->create([
                    'photo_url' => $photoPath,
                    'sort_order' => $nextPhotoSort,
                ]);
            }

            foreach ($this->pendingVideoEntries as $entry) {
                $album->videos()->create([
                    'video_url' => $entry['video_url'],
                    'title' => $entry['title'],
                    'sort_order' => $entry['sort_order'],
                    'is_active' => $entry['is_active'],
                ]);
            }
        });
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
