<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewInteractionController extends Controller
{
    public function toggleUpvote(Request $request, Review $review)
    {
        $user = Auth::user();

        // Proteksi 1 user = 1 upvote: jika sudah ada record di upvotes, hapus (toggle off); jika belum, tambah (toggle on)
        $existing = $review->upvotes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $upvoted = false;
        } else {
            $review->upvotes()->create([
                'user_id' => $user->id,
            ]);
            $upvoted = true;
        }

        $totalVotes = $review->upvotes()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'upvoted' => $upvoted,
                'total_votes' => $totalVotes,
            ]);
        }

        return back()->with('success', $upvoted ? 'Ulasan ditandai bermanfaat.' : 'Tanda bermanfaat dibatalkan.');
    }

    public function report(Request $request, Review $review)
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

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih, laporan ulasan sedang ditinjau admin.',
            ], 201);
        }

        return back()->with('success', 'Terima kasih, laporan ulasan sedang ditinjau admin.');
    }
}