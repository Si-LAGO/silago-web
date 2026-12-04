<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceDeal;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::where('role', 'user')->count();

        $productStats = Product::query()
            ->selectRaw("
                SUM(CASE WHEN status = 'available' AND verification_status = 'verified' THEN 1 ELSE 0 END) as active_products,
                SUM(CASE WHEN verification_status = 'pending' THEN 1 ELSE 0 END) as pending_verifications
            ")
            ->first();
        $activeProducts = (int) ($productStats->active_products ?? 0);
        $pendingVerifications = (int) ($productStats->pending_verifications ?? 0);

        $todayDeals = MarketplaceDeal::whereBetween('created_at', [today(), today()->endOfDay()])->count();
        $pendingReports = Report::where('status', 'pending')->count();

        $recentReports = Report::with(['reporter', 'product.images', 'reportedUser', 'marketplaceDeal'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10, ['*'], 'reports_page')
            ->withQueryString();

        // Generate 7-day chart data (always show 7 days even if no transactions)
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dates->push(now()->subDays($i)->startOfDay());
        }

        $recentTransactions = MarketplaceDeal::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartData = [
            'labels' => $dates->map(fn($date) => $date->format('d M'))->toArray(),
            'data' => $dates->map(fn($date) => $recentTransactions->get($date->format('Y-m-d'))?->total ?? 0)->toArray(),
        ];

        return view('admin.dashboard.index', compact(
            'totalUsers', 'activeProducts', 'todayDeals', 'pendingReports',
            'pendingVerifications', 'recentReports', 'chartData'
        ));
    }
}
