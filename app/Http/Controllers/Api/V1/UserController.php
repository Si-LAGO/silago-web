<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductListResource;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function show(Request $request, User $user)
    {
        $userId = (int) $user->id;

        $reviewStats = DB::table('reviews')
            ->where('reviewee_id', $userId)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')
            ->first();

        $dealStats = DB::table('marketplace_deals')
            ->where(function ($q) use ($userId) {
                $q->where('seller_id', $userId)
                    ->orWhere('buyer_id', $userId)
                    ->orWhere('cancelled_by', $userId);
            })
            ->selectRaw("
                SUM(CASE WHEN seller_id = ? AND status = 'completed' THEN 1 ELSE 0 END) as total_sold,
                SUM(CASE WHEN buyer_id = ? AND status = 'completed' THEN 1 ELSE 0 END) as total_bought,
                SUM(CASE WHEN cancelled_by = ? AND status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_deals
            ", [$userId, $userId, $userId])
            ->first();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email_verified_at' => $user->email_verified_at,
            // Nomor tampil di profil publik hanya bila diaktifkan pengguna.
            'phone' => ($user->show_phone && $user->phone) ? $user->phone : null,
            'has_phone' => ! empty($user->phone),
            'show_phone' => (bool) $user->show_phone,
            'profile_photo_url' => $user->profile_photo ? Storage::url($user->profile_photo) : null,
            'avatar_url' => $user->profile_photo ? Storage::url($user->profile_photo) : $user->avatar,
            'avg_rating' => round((float) ($reviewStats->avg_rating ?? 0.0), 1),
            'total_reviews' => (int) ($reviewStats->total_reviews ?? 0),
            'total_sold' => (int) ($dealStats->total_sold ?? 0),
            'total_bought' => (int) ($dealStats->total_bought ?? 0),
            'cancelled_deals' => (int) ($dealStats->cancelled_deals ?? 0),
        ]);
    }

    public function reviews(Request $request, User $user)
    {
        $reviews = Review::with('reviewer:id,name')
            ->where('reviewee_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($reviews);
    }

    public function products(Request $request, User $user)
    {
        if ($user->status === 'suspended') {
            return ProductListResource::collection(Product::whereRaw('1 = 0')->paginate(15));
        }

        $viewerId = $request->user()?->id;

        $products = Product::query()
            ->with(['seller', 'category', 'images' => fn ($q) => $q->orderBy('sort_order', 'asc')])
            ->when($viewerId !== null, function ($q) use ($viewerId) {
                $q->withExists(['favorites as is_favorited' => fn ($fq) => $fq->where('user_id', $viewerId)]);
            })
            ->where('seller_id', $user->id)
            ->where('status', 'available')
            ->where('verification_status', 'verified')
            ->where(function ($q) {
                $q->where('expires_at', '>', now())
                    ->orWhereNull('expires_at');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ProductListResource::collection($products);
    }
}
