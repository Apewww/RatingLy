<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $reviews = $user->reviews()
            ->with(['place.category', 'criteriaScore'])
            ->withCount('upvotes')
            ->latest()
            ->get();

        $bookmarksCount = $user->bookmarks()->count();
        $upvotesGivenCount = $user->upvotes()->count();

        return view('profile.index', compact('user', 'reviews', 'bookmarksCount', 'upvotesGivenCount'));
    }
}
