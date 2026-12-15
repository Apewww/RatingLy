<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlaceRequest;
use App\Http\Requests\Admin\UpdatePlaceRequest;
use App\Models\Category;
use App\Models\Place;
use App\Services\PlaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceService $placeService
    ) {}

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

    public function store(StorePlaceRequest $request): RedirectResponse
    {
        $this->placeService->createPlace($request->validated());

        return redirect()->route('admin.places.index')
            ->with('success', 'Tempat kuliner berhasil ditambahkan!');
    }

    public function edit(Place $place): View
    {
        $categories = Category::all();

        return view('admin.places.edit', compact('place', 'categories'));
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
