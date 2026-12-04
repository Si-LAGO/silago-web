<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\MarketplaceDeal;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, MarketplaceDeal $deal, NotificationService $notificationService)
    {
        $userId = $request->user()->id;

        if ($deal->status !== 'completed') {
            return response()->json(['message' => 'Hanya deal yang selesai yang dapat diulas.'], 400);
        }

        if ($deal->buyer_id !== $userId) {
            return response()->json([
                'message' => 'Hanya pembeli yang dapat memberikan ulasan.',
            ], 403);
        }

        $revieweeId = $deal->seller_id;

        $review = DB::transaction(function () use ($request, $deal, $userId, $revieweeId) {
            $lockedDeal = MarketplaceDeal::whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if ($lockedDeal->reviews()->where('reviewer_id', $userId)->exists()) {
                return null;
            }

            return $lockedDeal->reviews()->create([
                'reviewer_id' => $userId,
                'reviewee_id' => $revieweeId,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
        });

        if (! $review) {
            return response()->json(['message' => 'Anda sudah memberikan ulasan untuk deal ini.'], 409);
        }

        $notificationService->reviewReceived(
            $revieweeId,
            $deal,
            (string) $request->user()->name,
            (int) $review->rating,
            $review->id,
        );

        return (new ReviewResource($review))->response()->setStatusCode(201);
    }
}
