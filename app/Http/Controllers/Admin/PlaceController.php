<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlaceRequest;
use App\Http\Requests\Admin\UpdatePlaceRequest;
use App\Models\Place;
use App\Services\PlaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceService $placeService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category']);

        return view('admin.places.index', [
            'places' => $this->placeService->paginateAdminPlaces($filters),
            'categories' => $this->placeService->listCategories(),
            'search' => trim((string) ($filters['q'] ?? '')),
            'selectedCategory' => (string) ($filters['category'] ?? ''),
        ]);
    }

    public function create(): View
    {
        return view('admin.places.create', [
            'categories' => $this->placeService->listCategories(),
        ]);
    }

    public function store(StorePlaceRequest $request): RedirectResponse
    {
        $this->placeService->createPlace($request->validated());

        return redirect()->route('admin.places.index')
            ->with('success', 'Tempat kuliner berhasil ditambahkan!');
    }

    public function edit(Place $place): View
    {
        return view('admin.places.edit', [
            'place' => $place,
            'categories' => $this->placeService->listCategories(),
        ]);
    }

    public function update(UpdatePlaceRequest $request, Place $place): RedirectResponse
    {
        $this->placeService->updatePlace($place, $request->validated());

        return redirect()->route('admin.places.index')
            ->with('success', 'Data tempat kuliner berhasil diperbarui!');
    }

    public function destroy(Place $place): RedirectResponse
    {
        $this->placeService->deletePlace($place);

        return redirect()->route('admin.places.index')
            ->with('success', 'Tempat kuliner berhasil dihapus.');
    }
}
