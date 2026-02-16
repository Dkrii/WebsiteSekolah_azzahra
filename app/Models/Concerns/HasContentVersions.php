<?php

namespace App\Models\Concerns;

use App\Models\ContentVersion;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

trait HasContentVersions
{
    public static function bootHasContentVersions(): void
    {
        static::saved(function ($model): void {
            if (! $model->wasRecentlyCreated && ! $model->wasChanged()) {
                return;
            }

            $model->createContentVersion('Autosave');
        });
    }

    public function versions(): MorphMany
    {
        return $this->morphMany(ContentVersion::class, 'versionable');
    }

    public function createContentVersion(?string $notes = null, ?int $createdBy = null): void
    {
        $payload = $this->fresh()?->toArray() ?? $this->toArray();

        $this->versions()->create([
            'payload' => $payload,
            'notes' => $notes,
            'created_by' => $createdBy ?? Auth::id(),
        ]);

        $keepIds = $this->versions()
            ->latest('id')
            ->limit(5)
            ->pluck('id')
            ->all();

        if (! empty($keepIds)) {
            $this->versions()->whereNotIn('id', $keepIds)->delete();
        }
    }

    public function rollbackToVersion(ContentVersion $version): void
    {
        if ($version->versionable_type !== static::class || $version->versionable_id !== $this->getKey()) {
            return;
        }

        $payload = $version->payload ?? [];
        unset(
            $payload['id'],
            $payload['created_at'],
            $payload['updated_at'],
            $payload['deleted_at']
        );

        $this->fill($payload);
        $this->save();
    }
}
