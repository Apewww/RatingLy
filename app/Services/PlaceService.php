<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlaceService
{
    public function paginateAdminPlaces(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Place::with('category')
            ->category($filters['category'] ?? null)
            ->search($filters['q'] ?? null)
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function listCategories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function createPlace(array $data): Place
    {
        return DB::transaction(function () use ($data): Place {
            $payload = $this->prepareAttributes($data, 'Indonesia');
            $payload['slug'] = $this->generateUniqueSlug($data['name']);
            $payload['cover_image'] = $this->storeImage($data['cover_image'] ?? null, 'places/covers');
            $payload['gallery'] = $this->storeGallery($data['gallery'] ?? []);
            $payload['avg_rating'] = 0.00;
            $payload['avg_total_score'] = 0.00;
            $payload['total_reviews'] = 0;

            return Place::create($payload);
        });
    }

    public function updatePlace(Place $place, array $data): Place
    {
        return DB::transaction(function () use ($place, $data): Place {
            $payload = $this->prepareAttributes($data, $place->city ?: 'Bandung');
            $oldCover = null;

            if (($data['cover_image'] ?? null) instanceof UploadedFile) {
                $oldCover = $place->cover_image;
                $payload['cover_image'] = $this->storeImage($data['cover_image'], 'places/covers');
            }

            $payload['gallery'] = $this->syncGallery(
                $place->gallery ?? [],
                $data['remove_gallery'] ?? [],
                $data['gallery'] ?? []
            );

            $place->update($payload);
            $this->deleteStoredFile($oldCover);

            return $place->fresh();
        });
    }

    public function deletePlace(Place $place): void
    {
        DB::transaction(function () use ($place): void {
            $this->deleteStoredFile($place->cover_image);
            foreach ($place->gallery ?? [] as $photoPath) {
                $this->deleteStoredFile($photoPath);
            }
            $place->delete();
        });
    }

    private function prepareAttributes(array $data, string $fallbackCity = 'Bandung'): array
    {
        $fields = [
            'category_id', 'name', 'address', 'city', 'description',
            'latitude', 'longitude', 'google_maps_url', 'price_range', 'operational_hours', 'phone',
        ];
        $payload = array_intersect_key($data, array_flip($fields));
        $payload['city'] = filled($data['city'] ?? null) ? trim((string) $data['city']) : $fallbackCity;
        $payload['facilities'] = array_values(array_filter((array) ($data['facilities'] ?? [])));

        return $payload;
    }

    private function generateUniqueSlug(string $name): string
    {
        return Str::slug($name).'-'.Str::lower(Str::random(5));
    }

    private function storeImage(?UploadedFile $file, string $directory): ?string
    {
        return $file instanceof UploadedFile ? $file->store($directory, 'public') : null;
    }

    private function storeGallery(array $files): array
    {
        return collect($files)
            ->filter(fn ($file) => $file instanceof UploadedFile)
            ->map(fn (UploadedFile $file): string => $file->store('places/gallery', 'public'))
            ->values()
            ->all();
    }

    private function syncGallery(array $existing, array $removed, array $added): array
    {
        foreach ($removed as $path) {
            if (in_array($path, $existing, true)) {
                $this->deleteStoredFile($path);
            }
        }

        $kept = array_values(array_diff($existing, $removed));

        return array_merge($kept, $this->storeGallery($added));
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! empty($path) && ! str_starts_with(ltrim($path, '/'), 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
