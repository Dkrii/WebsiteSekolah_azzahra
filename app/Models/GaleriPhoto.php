<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'photo_url',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (self $photo): void {
            $photo->fillAlbumCoverIfEmpty((int) $photo->album_id, $photo->photo_url);
        });

        static::updated(function (self $photo): void {
            $originalAlbumId = (int) $photo->getOriginal('album_id');
            $currentAlbumId = (int) $photo->album_id;
            $originalPhotoUrl = (string) $photo->getOriginal('photo_url');

            if ($photo->wasChanged('photo_url')) {
                $photo->deleteLocalMedia($originalPhotoUrl);
            }

            if ($photo->wasChanged('album_id')) {
                $photo->refreshAlbumCoverIfMatches($originalAlbumId, $originalPhotoUrl);
                $photo->fillAlbumCoverIfEmpty($currentAlbumId, $photo->photo_url);

                return;
            }

            if ($photo->wasChanged('photo_url')) {
                $album = GaleriAlbum::find($currentAlbumId);

                if (! $album) {
                    return;
                }

                if ($album->cover_url === $originalPhotoUrl || blank($album->cover_url)) {
                    $album->update(['cover_url' => $photo->photo_url]);
                }
            }
        });

        static::deleted(function (self $photo): void {
            $photo->refreshAlbumCoverIfMatches((int) $photo->album_id, $photo->photo_url);
            $photo->deleteLocalMedia($photo->photo_url);
        });
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GaleriAlbum::class, 'album_id');
    }

    private function fillAlbumCoverIfEmpty(int $albumId, string $photoUrl): void
    {
        if ($albumId <= 0 || blank($photoUrl)) {
            return;
        }

        $album = GaleriAlbum::find($albumId);

        if (! $album || filled($album->cover_url)) {
            return;
        }

        $album->update(['cover_url' => $photoUrl]);
    }

    private function refreshAlbumCoverIfMatches(int $albumId, ?string $currentCover): void
    {
        if ($albumId <= 0 || blank($currentCover)) {
            return;
        }

        $album = GaleriAlbum::find($albumId);

        if (! $album || $album->cover_url !== $currentCover) {
            return;
        }

        $nextCover = static::query()
            ->where('album_id', $albumId)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->value('photo_url');

        $album->update(['cover_url' => $nextCover]);
    }

    private function deleteLocalMedia(?string $path): void
    {
        if (blank($path) || Str::startsWith((string) $path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete((string) $path);
    }
}
