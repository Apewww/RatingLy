<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $reviews = $user->reviews()
            ->with(['place.category', 'multiCriteriaScore'])
            ->withCount('upvotes')
            ->latest()
            ->get();

        $bookmarksCount = $user->bookmarks()->count();
        $upvotesGivenCount = $user->upvotes()->count();

        return view('profile.index', compact('user', 'reviews', 'bookmarksCount', 'upvotesGivenCount'));
    }
}