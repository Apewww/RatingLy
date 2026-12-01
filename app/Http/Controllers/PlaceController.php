<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Services\PlaceFilterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceFilterService $placeFilterService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only([
            'q',
            'category',
            'price_range',
            'min_wifi',
            'min_score',
        ]);

        $sort = (string) $request->input('sort', 'score_desc');

        $query = Place::query()
            ->with('category')
            ->withAvg('reviews as avg_taste_score', 'taste_score')
            ->withAvg('reviews as avg_ambience_score', 'ambience_score')
            ->withAvg('reviews as avg_wifi_socket_score', 'wifi_socket_score')
            ->withAvg('reviews as avg_price_value_score', 'price_value_score');

        $this->placeFilterService->apply($query, $filters);
        $this->placeFilterService->sortByCriteria($query, $sort);

        $places = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $priceRanges = ['15k-40k', '25k-50k', '50k-100k', '100k+'];

        return view('places.index', [
            'places' => $places,
            'categories' => $categories,
            'priceRanges' => $priceRanges,
        ]);
    }

    public function filter(Request $request): JsonResponse
    {
        $filters = $request->only([
            'q',
            'category',
            'price_range',
            'min_wifi',
            'min_score',
        ]);

        $sort = (string) $request->input('sort', 'score_desc');

        $query = Place::query()
            ->with('category')
            ->withAvg('reviews as avg_taste_score', 'taste_score')
            ->withAvg('reviews as avg_ambience_score', 'ambience_score')
            ->withAvg('reviews as avg_wifi_socket_score', 'wifi_socket_score')
            ->withAvg('reviews as avg_price_value_score', 'price_value_score');

        $this->placeFilterService->apply($query, $filters);
        $this->placeFilterService->sortByCriteria($query, $sort);

        $places = $query->paginate(9)->withQueryString();

        return response()->json([
            'data' => $places,
        ]);
    }

    public function show(int $id): View
    {
        $place = Place::with('category')->findOrFail($id);

        return view('places.show', [
            'place' => $place,
        ]);
    }
}