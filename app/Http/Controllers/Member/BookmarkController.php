<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(): View
    {
        $places = Auth::user()
            ->bookmarkedPlaces()
            ->with('category')
            ->orderByDesc('avg_rating')
            ->get();

        return view('bookmarks.index', compact('places'));
    }

    public function toggle(Request $request, Place $place): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $exists = $user->bookmarks()->where('place_id', $place->id)->exists();

        if ($exists) {
            $user->bookmarkedPlaces()->detach($place->id);
            $active = false;
            $message = 'Tempat dihapus dari daftar favorit.';
        } else {
            $user->bookmarkedPlaces()->attach($place->id);
            $active = true;
            $message = 'Tempat ditambahkan ke daftar favorit.';
        }

        $count = $user->bookmarks()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $count,
                'active' => $active,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
