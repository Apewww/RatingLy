<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PlaceService
{
    public function createPlace(array $data): Place
    {
        return DB::transaction(function () use ($data) {
            $attributes = $this->placeAttributes($data);
            $attributes['slug'] = $this->uniqueSlug($attributes['name']);
            $attributes['city'] = $attributes['city'] ?? 'Cimahi';
            $attributes['facilities'] = $attributes['facilities'] ?? [];
            $attributes['avg_rating'] = 0.00;
            $attributes['avg_total_score'] = 0.00;
            $attributes['total_reviews'] = 0;

            $place = Place::create($attributes);
            $this->syncPhotos($place, $data);

            return $place;
        });
    }

    public function updatePlace(Place $place, array $data): void
    {
        DB::transaction(function () use ($place, $data) {
            $attributes = $this->placeAttributes($data);
            $attributes['facilities'] = $attributes['facilities'] ?? [];

            if ($place->name !== $attributes['name']) {
                $attributes['slug'] = $this->uniqueSlug($attributes['name']);
            }

            $place->update($attributes);
            $this->syncPhotos($place, $data);
        });
    }

    public function deletePlace(Place $place): void
    {
        $photoPaths = collect([$place->cover_image])
            ->merge($place->gallery ?? [])
            ->filter()
            ->unique()
            ->values()
            ->all();

        DB::transaction(fn () => $place->delete());
        $this->deleteStoredFiles($photoPaths);
    }

    public function syncPhotos(Place $place, array $photos): void
    {
        $gallery = $place->gallery ?? [];
        $removedGallery = array_intersect($gallery, $photos['remove_gallery'] ?? []);
        $gallery = array_values(array_diff($gallery, $removedGallery));
        $newGallery = $this->storeUploadedPhotos($photos['gallery'] ?? []);
        $oldCover = $place->cover_image;

        if (isset($photos['cover_image'])) {
            $place->cover_image = $photos['cover_image']->store('places/covers', 'public');
        }

        $place->gallery = array_merge($gallery, $newGallery);
        $place->save();

        $filesToDelete = array_values($removedGallery);
        if ($oldCover && isset($photos['cover_image'])) {
            $filesToDelete[] = $oldCover;
        }
        $this->deleteStoredFiles($filesToDelete);
    }

    public function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: 'place';
        $slug = $baseSlug;
        $suffix = 1;

        while (Place::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . ++$suffix;
        }

        return $slug;
    }

    private function placeAttributes(array $data): array
    {
        unset($data['cover_image'], $data['gallery'], $data['remove_gallery']);

        return $data;
    }

    private function storeUploadedPhotos(array $photos): array
    {
        return array_map(
            fn (UploadedFile $photo) => $photo->store('places/gallery', 'public'),
            $photos
        );
    }

    private function deleteStoredFiles(array $paths): void
    {
        $existingPaths = array_filter(
            $paths,
            fn (string $path) => Storage::disk('public')->exists($path)
        );

        if ($existingPaths && ! Storage::disk('public')->delete($existingPaths)) {
            throw new RuntimeException('One or more place photos could not be deleted.');
        }
    }
}
