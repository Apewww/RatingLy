<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index()
    {
        $places = Auth::user()
            ->bookmarks()
            ->with('category')
            ->orderByDesc('avg_total_score')
            ->get();

        return view('bookmarks.index', compact('places'));
    }

    public function toggle(Request $request, Place $place)
    {
        $user = Auth::user();
        $exists = $user->bookmarks()->where('place_id', $place->id)->exists();

        if ($exists) {
            $user->bookmarks()->detach($place->id);
            $bookmarked = false;
            $message = 'Tempat dihapus dari daftar favorit.';
        } else {
            $user->bookmarks()->attach($place->id);
            $bookmarked = true;
            $message = 'Tempat ditambahkan ke daftar favorit.';
        }

        $totalBookmarks = $user->bookmarks()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'bookmarked' => $bookmarked,
                'total_bookmarks' => $totalBookmarks,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}