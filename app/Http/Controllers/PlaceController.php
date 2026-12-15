<?php

namespace App\Http\Controllers;

use App\Services\PlaceFilterService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceFilterService $placeFilterService
    ) {}

    public function home(): View
    {
        return view('home', $this->placeFilterService->buildHomeData());
    }

    public function index(Request $request): View
    {
        return view('places.index', $this->placeFilterService->buildCatalogData($request));
    }
}
