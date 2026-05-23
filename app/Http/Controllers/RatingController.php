<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rateable_id' => 'required|integer',
            'rateable_type' => 'required|in:App\\Models\\Donor,App\\Models\\Hospital',
            'score' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $validated['rater_id'] = Auth::id();

        // Prevent duplicate ratings
        $existing = Rating::where('rater_id', Auth::id())
            ->where('rateable_id', $validated['rateable_id'])
            ->where('rateable_type', $validated['rateable_type'])
            ->first();

        if ($existing) {
            $existing->update($validated);
            $message = 'Rating updated!';
        } else {
            Rating::create($validated);
            $message = 'Rating submitted!';
        }

        // Update the rateable's reputation score
        $rateable = $validated['rateable_type']::find($validated['rateable_id']);
        if ($rateable) {
            $avgScore = $rateable->ratings()->avg('score');
            $rateable->update(['reputation_score' => round($avgScore * 20)]); // Scale to 0-100
        }

        return back()->with('success', $message);
    }
}
