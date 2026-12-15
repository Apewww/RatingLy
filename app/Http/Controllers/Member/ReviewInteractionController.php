<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewInteractionController extends Controller
{
    public function toggleUpvote(Request $request, Review $review): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $existing = $review->upvotes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $active = false;
        } else {
            $review->upvotes()->create(['user_id' => $user->id]);
            $active = true;
        }

        $count = $review->upvotes()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $count,
                'active' => $active,
            ]);
        }

        return back()->with('success', $active ? 'Ulasan ditandai bermanfaat.' : 'Tanda bermanfaat dibatalkan.');
    }

    public function report(Request $request, Review $review): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $reasonText = $validated['reason'];
        if (! empty($validated['notes'])) {
            $reasonText .= ' - ' . trim($validated['notes']);
        }

        Report::create([
            'user_id' => Auth::id(),
            'review_id' => $review->id,
            'reason' => $reasonText,
            'status' => 'pending',
        ]);

        $message = 'Terima kasih, laporan ulasan sedang ditinjau admin.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ], 201);
        }

        return back()->with('success', $message);
    }
}
