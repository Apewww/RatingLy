<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function index(): View
    {
        $places = Place::with('category')->latest()->paginate(10);
        return view('admin.places.index', compact('places'));
    }

    public function create(): View
    {
        $categories = Category::all();
        return view('admin.places.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:150',
            'address'           => 'required|string',
            'city'              => 'nullable|string|max:100',
            'description'       => 'nullable|string',
            'latitude'          => 'nullable|numeric|between:-90,90',
            'longitude'         => 'nullable|numeric|between:-180,180',
            'price_range'       => 'required|string|max:30',
            'operational_hours' => 'nullable|string|max:100',
            'phone'             => 'nullable|string|max:30',
            'facilities'        => 'nullable|array',
            'cover_image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery.*'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Generate slug unik
        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        $validated['city'] = $validated['city'] ?? 'Cimahi';

        // Simpan Foto Cover Utama
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('places/covers', 'public');
        }

        // Simpan Multi-Foto Galeri
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $photo) {
                $galleryPaths[] = $photo->store('places/gallery', 'public');
            }
        }
        $validated['gallery'] = $galleryPaths;
        $validated['avg_total_score'] = 0.00;
        $validated['avg_rating'] = 0.00;
        $validated['total_reviews'] = 0;

        Place::create($validated);

        return redirect()->route('admin.places.index')
            ->with('success', 'Tempat kuliner berhasil ditambahkan!');
    }

    public function edit(Place $place): View
    {
        $categories = Category::all();
        return view('admin.places.edit', compact('place', 'categories'));
    }

    public function update(Request $request, Place $place): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:150',
            'address'           => 'required|string',
            'city'              => 'nullable|string|max:100',
            'description'       => 'nullable|string',
            'latitude'          => 'nullable|numeric|between:-90,90',
            'longitude'         => 'nullable|numeric|between:-180,180',
            'price_range'       => 'required|string|max:30',
            'operational_hours' => 'nullable|string|max:100',
            'phone'             => 'nullable|string|max:30',
            'facilities'        => 'nullable|array',
            'cover_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery.*'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_gallery'    => 'nullable|array',
        ]);

        // Update Cover Image jika diunggah ulang
        if ($request->hasFile('cover_image')) {
            if ($place->cover_image) {
                Storage::disk('public')->delete($place->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('places/covers', 'public');
        }

        // Manajemen Galeri: Hapus foto yang dicentang + Tambah foto baru
        $currentGallery = $place->gallery ?? [];

        if (!empty($validated['remove_gallery'])) {
            foreach ($validated['remove_gallery'] as $photoToRemove) {
                Storage::disk('public')->delete($photoToRemove);
                $currentGallery = array_values(array_filter($currentGallery, fn($p) => $p !== $photoToRemove));
            }
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $photo) {
                $currentGallery[] = $photo->store('places/gallery', 'public');
            }
        }

        $validated['gallery'] = $currentGallery;
        $validated['facilities'] = $request->input('facilities', []);

        $place->update($validated);

        return redirect()->route('admin.places.index')
            ->with('success', 'Data tempat kuliner berhasil diperbarui!');
    }

    public function destroy(Place $place): RedirectResponse
    {
        if ($place->cover_image) {
            Storage::disk('public')->delete($place->cover_image);
        }

        foreach ($place->gallery ?? [] as $photo) {
            Storage::disk('public')->delete($photo);
        }

        $place->delete();

        return redirect()->route('admin.places.index')
            ->with('success', 'Tempat kuliner berhasil dihapus.');
    }
}