<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\ReviewResource;
use App\Http\Resources\UserResource;
use App\Jobs\SendPushNotification;
use App\Models\Favorite;
use App\Models\MarketplaceDeal;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function me(Request $request)
    {
        return response()->json(['user' => new UserResource($request->user())]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();

        $data = [];
        if ($request->has('name')) {
            $data['name'] = $request->name;
        }

        // Nomor telepon diubah lewat endpoint khusus (PhoneController),
        // jadi tidak di-set di sini.

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $file = $request->file('profile_photo');
            $ext = strtolower($file->extension() ?: 'jpg');
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $ext = 'jpg';
            }
            $filename = Str::uuid().'.'.$ext;
            $path = $file->storeAs('profile-photos', $filename, 'public');
            $data['profile_photo'] = $path;
        } elseif ($request->boolean('remove_profile_photo')) {
            // Hapus foto profil bila diminta.
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $data['profile_photo'] = null;
        }

        $user->update($data);

        return response()->json(['user' => new UserResource($user->fresh())]);
    }

    public function updateFcmToken(Request $request)
    {
        $data = $request->validate(['fcm_token' => 'nullable|string']);
        $token = trim((string) ($data['fcm_token'] ?? ''));
        $request->user()->update(['fcm_token' => $token !== '' ? $token : null]);

        \Log::info('FCM token updated', [
            'user_id' => $request->user()->id,
            'token_prefix' => $token ? substr($token, 0, 12).'...' : 'null',
        ]);

        return response()->json(['message' => 'FCM Token updated']);
    }

    public function testPushNotification(Request $request)
    {
        $user = $request->user();

        if (! $user->fcm_token) {
            return response()->json([
                'message' => 'No FCM token found. Please login again to register token.',
            ], 400);
        }

        SendPushNotification::dispatchSync(
            $user->id,
            'Test Notifikasi',
            'Ini adalah test push notification dari SILAGO. Jika kamu melihat ini, notifikasi berhasil!',
            ['type' => 'test', 'timestamp' => now()->toIso8601String()]
        );

        return response()->json([
            'message' => 'Test notification sent. Check your device.',
            'token_prefix' => substr($user->fcm_token, 0, 12).'...',
        ]);
    }

    public function summary(Request $request)
    {
        $userId = (int) $request->user()->id;

        // Konsolidasi 10 query marketplace_deals menjadi 1 query agregasi tunggal.
        $dealStats = DB::table('marketplace_deals')
            ->where(function ($q) use ($userId) {
                $q->where('seller_id', $userId)
                    ->orWhere('buyer_id', $userId)
                    ->orWhere('cancelled_by', $userId);
            })
            ->selectRaw("
                SUM(CASE WHEN seller_id = ? AND status = 'completed' THEN 1 ELSE 0 END) as total_sold,
                SUM(CASE WHEN buyer_id = ? AND status = 'completed' THEN 1 ELSE 0 END) as total_bought,
                SUM(CASE WHEN seller_id = ? AND status = 'completed' THEN quantity ELSE 0 END) as total_sold_items,
                SUM(CASE WHEN buyer_id = ? AND status = 'completed' THEN quantity ELSE 0 END) as total_bought_items,
                SUM(CASE WHEN seller_id = ? AND status = 'completed' THEN agreed_price * quantity ELSE 0 END) as total_sales_amount,
                SUM(CASE WHEN buyer_id = ? AND status = 'completed' THEN agreed_price * quantity ELSE 0 END) as total_purchase_amount,
                SUM(CASE WHEN (buyer_id = ? OR seller_id = ?) THEN 1 ELSE 0 END) as total_transactions,
                SUM(CASE WHEN (buyer_id = ? OR seller_id = ?) AND status IN ('negotiating', 'agreed') THEN 1 ELSE 0 END) as active_deals,
                SUM(CASE WHEN cancelled_by = ? AND status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_deals
            ", [$userId, $userId, $userId, $userId, $userId, $userId, $userId, $userId, $userId, $userId, $userId])
            ->first();

        // Konsolidasi 3 query reviews menjadi 1 query agregasi tunggal.
        $reviewStats = DB::table('reviews')
            ->where(function ($q) use ($userId) {
                $q->where('reviewee_id', $userId)
                    ->orWhere('reviewer_id', $userId);
            })
            ->selectRaw('
                AVG(CASE WHEN reviewee_id = ? THEN rating END) as avg_rating,
                SUM(CASE WHEN reviewee_id = ? THEN 1 ELSE 0 END) as total_reviews,
                SUM(CASE WHEN reviewer_id = ? THEN 1 ELSE 0 END) as reviews_given
            ', [$userId, $userId, $userId])
            ->first();

        // Konsolidasi 2 query products menjadi 1 query agregasi tunggal.
        $productStats = DB::table('products')
            ->where('seller_id', $userId)
            ->whereNull('deleted_at')
            ->selectRaw("
                COUNT(*) as total_products,
                SUM(CASE WHEN status = 'available' AND verification_status = 'verified' THEN 1 ELSE 0 END) as active_products
            ")
            ->first();

        $totalFavorites = Favorite::where('user_id', $userId)->count();

        $recentReviews = Review::with([
            'reviewer:id,name,profile_photo',
            'reviewee:id,name,profile_photo',
            'marketplaceDeal.product:id,name,price',
        ])
            ->where('reviewee_id', $userId)
            ->latest('id')
            ->limit(3)
            ->get();

        $totalSalesAmount = (float) ($dealStats->total_sales_amount ?? 0);
        $totalPurchaseAmount = (float) ($dealStats->total_purchase_amount ?? 0);

        return response()->json([
            'avg_rating' => round((float) ($reviewStats->avg_rating ?? 0), 1),
            'total_reviews' => (int) ($reviewStats->total_reviews ?? 0),
            'reviews_given' => (int) ($reviewStats->reviews_given ?? 0),
            'total_sold' => (int) ($dealStats->total_sold ?? 0),
            'total_bought' => (int) ($dealStats->total_bought ?? 0),
            'total_sold_items' => (int) ($dealStats->total_sold_items ?? 0),
            'total_bought_items' => (int) ($dealStats->total_bought_items ?? 0),
            'total_sales_amount' => $totalSalesAmount,
            'total_purchase_amount' => $totalPurchaseAmount,
            'balance' => $totalSalesAmount - $totalPurchaseAmount,
            'active_products' => (int) ($productStats->active_products ?? 0),
            'total_products' => (int) ($productStats->total_products ?? 0),
            'active_deals' => (int) ($dealStats->active_deals ?? 0),
            'total_transactions' => (int) ($dealStats->total_transactions ?? 0),
            'cancelled_deals' => (int) ($dealStats->cancelled_deals ?? 0),
            'total_favorites' => $totalFavorites,
            'recent_reviews' => ReviewResource::collection($recentReviews)->resolve($request),
        ]);
    }

    /**
     * Ulasan yang diterima atau diberikan oleh user yang sedang login.
     */
    public function reviews(Request $request)
    {
        $user = $request->user();
        $type = $request->query('type', 'received');

        $query = Review::with([
            'reviewer:id,name,profile_photo',
            'reviewee:id,name,profile_photo',
            'marketplaceDeal.product:id,name,price',
        ]);

        if ($type === 'given') {
            $query->where('reviewer_id', $user->id);
        } else {
            $query->where('reviewee_id', $user->id);
        }

        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min($perPage, 50));

        $reviews = $query->latest('id')->paginate($perPage);

        return ReviewResource::collection($reviews);
    }
}
