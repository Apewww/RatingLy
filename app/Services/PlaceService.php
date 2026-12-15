<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlaceService
{
    public function createPlace(array $data): Place
    {
        return DB::transaction(function () use ($data) {
            $data['slug'] = $this->uniqueSlug($data['name']);
            $data['city'] = $data['city'] ?? 'Bandung';
            $data['avg_rating'] = 0.00;
            $data['total_reviews'] = 0;

            $place = Place::create($data);
            $this->syncPhotos($place, $data);

            return $place;
        });
    }

    public function updatePlace(Place $place, array $data): void
    {
        DB::transaction(function () use ($place, $data) {
            if ($place->name !== $data['name']) {
                $data['slug'] = $this->uniqueSlug($data['name']);
            }

            $place->update($data);
            $this->syncPhotos($place, $data);
        });
    }

    public function deletePlace(Place $place): void
    {
        DB::transaction(function () use ($place) {
            foreach ($place->photos as $photo) {
                Storage::disk('public')->delete($photo->file_path);
            }
            $place->delete();
        });
    }

    public function syncPhotos(Place $place, array $photos): void
    {
        $this->removeDeletedPhotos($place, $photos['delete_photos'] ?? []);
        $this->storeNewPhotos($place, $photos['photos'] ?? []);
        $this->updatePrimaryPhoto($place, $photos['primary_photo'] ?? null);
    }

    public function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $count = Place::where('slug', 'like', "{$base}%")->count();

        return $count > 0 ? "{$base}-" . ($count + 1) : $base;
    }

    private function removeDeletedPhotos(Place $place, array $photoIds): void
    {
        if (empty($photoIds)) {
            return;
        }

        $targets = $place->photos()->whereIn('id', $photoIds)->get();
        foreach ($targets as $photo) {
            Storage::disk('public')->delete($photo->file_path);
            $photo->delete();
        }
    }

    private function storeNewPhotos(Place $place, array $uploadedFiles): void
    {
        if (empty($uploadedFiles)) {
            return;
        }

        $hasPrimary = $place->photos()->where('is_primary', true)->exists();
        $nextOrder = (int) $place->photos()->max('sort_order');

        foreach ($uploadedFiles as $index => $file) {
            $path = $file->store('places', 'public');
            $place->photos()->create([
                'file_path'  => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => ++$nextOrder,
            ]);
        }
    }

    private function updatePrimaryPhoto(Place $place, ?int $primaryId): void
    {
        if (! $primaryId) {
            return;
        }

        $place->photos()->update(['is_primary' => false]);
        $place->photos()->where('id', $primaryId)->update(['is_primary' => true]);
    }
}