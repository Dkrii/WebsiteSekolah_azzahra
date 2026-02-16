<?php

namespace App\Filament\Resources\GaleriAlbumResource\Pages;

use App\Filament\Resources\GaleriAlbumResource;
use Filament\Pages\Actions;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\EditRecord;

class EditGaleriAlbum extends EditRecord
{
    protected static string $resource = GaleriAlbumResource::class;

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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['photo_files'] = [];
        $data['photo_entries'] = $this->record->photos
            ->map(fn ($photo): array => [
                'id' => $photo->id,
                'photo_url' => $photo->photo_url,
                'caption' => $photo->caption,
                'sort_order' => $photo->sort_order,
            ])
            ->values()
            ->all();
        $data['video_entries'] = $this->record->videos
            ->map(fn ($video): array => [
                'id' => $video->id,
                'video_url' => $video->video_url,
                'title' => $video->title,
                'sort_order' => $video->sort_order,
                'is_active' => (bool) $video->is_active,
            ])
            ->values()
            ->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->pendingPhotoFiles = collect($data['photo_files'] ?? [])
            ->filter(fn ($path) => filled($path))
            ->values()
            ->all();

        $this->pendingPhotoEntries = collect($data['photo_entries'] ?? [])
            ->filter(fn (array $entry) => filled($entry['photo_url'] ?? null))
            ->map(function (array $entry, int $index): array {
                return [
                    'id' => isset($entry['id']) ? (int) $entry['id'] : null,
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
                    'id' => isset($entry['id']) ? (int) $entry['id'] : null,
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

    protected function afterSave(): void
    {
        DB::transaction(function (): void {
            $album = $this->record;

            $existingPhotoIds = $album->photos()->pluck('id')->all();
            $keptPhotoIds = [];

            foreach ($this->pendingPhotoEntries as $entry) {
                $payload = [
                    'photo_url' => $entry['photo_url'],
                    'caption' => $entry['caption'],
                    'sort_order' => $entry['sort_order'],
                ];

                $photoId = $entry['id'] ?? null;
                if ($photoId && in_array($photoId, $existingPhotoIds, true)) {
                    $album->photos()->whereKey($photoId)->update($payload);
                    $keptPhotoIds[] = $photoId;

                    continue;
                }

                $createdPhoto = $album->photos()->create($payload);
                $keptPhotoIds[] = (int) $createdPhoto->id;
            }

            $album->photos()
                ->when(
                    count($keptPhotoIds) > 0,
                    fn ($query) => $query->whereNotIn('id', $keptPhotoIds),
                    fn ($query) => $query
                )
                ->delete();

            $nextPhotoSort = (int) ($album->photos()->max('sort_order') ?? -1);
            foreach ($this->pendingPhotoFiles as $photoPath) {
                $nextPhotoSort++;

                $album->photos()->create([
                    'photo_url' => $photoPath,
                    'sort_order' => $nextPhotoSort,
                ]);
            }

            $existingVideoIds = $album->videos()->pluck('id')->all();
            $keptVideoIds = [];

            foreach ($this->pendingVideoEntries as $entry) {
                $payload = [
                    'video_url' => $entry['video_url'],
                    'title' => $entry['title'],
                    'sort_order' => $entry['sort_order'],
                    'is_active' => $entry['is_active'],
                ];

                $videoId = $entry['id'] ?? null;
                if ($videoId && in_array($videoId, $existingVideoIds, true)) {
                    $album->videos()->whereKey($videoId)->update($payload);
                    $keptVideoIds[] = $videoId;

                    continue;
                }

                $createdVideo = $album->videos()->create($payload);
                $keptVideoIds[] = (int) $createdVideo->id;
            }

            $album->videos()
                ->when(
                    count($keptVideoIds) > 0,
                    fn ($query) => $query->whereNotIn('id', $keptVideoIds),
                    fn ($query) => $query
                )
                ->delete();
        });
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
