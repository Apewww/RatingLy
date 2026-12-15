<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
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

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (filled($validated['password'] ?? null)) {
            $payload['password'] = $validated['password'];
        }

        $request->user()->update($payload);

        return redirect()->route('profile.index')->with('success', 'Profil akun berhasil diperbarui.');
    }
}
