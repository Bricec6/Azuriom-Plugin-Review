<?php

namespace Azuriom\Plugin\Review\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\Review\Models\Review;
use Azuriom\Plugin\Review\Requests\ReviewRequest;

class ReviewController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewRequest $request)
    {
        $user = auth()->user();
        $userReviews = Review::local()->where('author_id', $user->id);
        $maxReviews = (int) setting('review.max-reviews', 1);

        if ($maxReviews > 0 && (clone $userReviews)->count() >= $maxReviews) {
            return back()->with('error', trans_choice('review::messages.validation.max-reviews', $maxReviews, ['count' => $maxReviews]));
        }

        $cooldownDays = (int) setting('review.cooldown-days', 0);
        $lastReview = $cooldownDays > 0 ? (clone $userReviews)->latest()->first() : null;

        if ($lastReview !== null && $lastReview->created_at->copy()->addDays($cooldownDays)->isFuture()) {
            return back()->withInput()->with('error', trans('review::messages.validation.cooldown', [
                'date' => format_date($lastReview->created_at->copy()->addDays($cooldownDays), true),
            ]));
        }

        Review::create($request->validated());

        return to_route('review.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws \LogicException
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return to_route('review.index');
    }
}
