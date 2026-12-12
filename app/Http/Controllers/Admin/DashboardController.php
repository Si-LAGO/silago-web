<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceDeal;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::where('role', 'user')->count();

        // Konsolidasi seluruh statistik produk dalam 1 query agregasi tunggal.
        $productStats = Product::query()
            ->selectRaw("
                COUNT(*) as total_products,
                SUM(CASE WHEN status = 'available' AND verification_status = 'verified' THEN 1 ELSE 0 END) as active_products,
                SUM(CASE WHEN status = 'reserved' THEN 1 ELSE 0 END) as reserved_products,
                SUM(CASE WHEN status = 'sold' THEN 1 ELSE 0 END) as sold_products,
                SUM(CASE WHEN verification_status = 'pending' THEN 1 ELSE 0 END) as pending_verifications,
                SUM(CASE WHEN verification_status = 'rejected' THEN 1 ELSE 0 END) as rejected_products
            ")
            ->first();

        $activeProducts = (int) ($productStats->active_products ?? 0);
        $pendingVerifications = (int) ($productStats->pending_verifications ?? 0);

        $productSummary = [
            'total'     => (int) ($productStats->total_products ?? 0),
            'available' => $activeProducts,
            'reserved'  => (int) ($productStats->reserved_products ?? 0),
            'sold'      => (int) ($productStats->sold_products ?? 0),
            'pending'   => $pendingVerifications,
            'rejected'  => (int) ($productStats->rejected_products ?? 0),
        ];

        $todayDeals = MarketplaceDeal::whereBetween('created_at', [today(), today()->endOfDay()])->count();
        $pendingReports = Report::where('status', 'pending')->count();

        // Laporan pending terbaru (tanpa tabel berat di dashboard)
        $recentReports = Report::with(['reporter:id,name,email,profile_photo,avatar', 'product.images', 'reportedUser:id,name', 'marketplaceDeal:id,status'])
            ->where('status', 'pending')
            ->latest('id')
            ->limit(5)
            ->get();

        // Barang yang menunggu verifikasi terbaru
        $pendingProducts = Product::with([
                'seller:id,name',
                'category:id,name',
                'images' => fn ($q) => $q->orderBy('sort_order', 'asc'),
            ])
            ->where('verification_status', 'pending')
            ->latest('id')
            ->limit(5)
            ->get();

        // Daftar status barang terkini (lintas status)
        $recentProducts = Product::with([
                'seller:id,name',
                'category:id,name',
                'images' => fn ($q) => $q->orderBy('sort_order', 'asc'),
            ])
            ->latest('updated_at')
            ->limit(6)
            ->get();

        // Data chart transaksi 7 hari terakhir (selalu lengkap 7 hari)
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dates->push(now()->subDays($i)->startOfDay());
        }

        $recentTransactions = MarketplaceDeal::query()
            ->selectRaw("DATE(created_at) as date, COUNT(*) as total, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $dailyTotals = $dates->map(fn ($d) => (int) ($recentTransactions->get($d->format('Y-m-d'))?->total ?? 0))->toArray();
        $dailyCompleted = $dates->map(fn ($d) => (int) ($recentTransactions->get($d->format('Y-m-d'))?->completed ?? 0))->toArray();

        $total7Days = array_sum($dailyTotals);
        $completed7Days = array_sum($dailyCompleted);

        $chartData = [
            'labels'         => $dates->map(fn ($d) => $d->translatedFormat('d M'))->toArray(),
            'fullDates'      => $dates->map(fn ($d) => $d->translatedFormat('l, d M Y'))->toArray(),
            'data'           => $dailyTotals,
            'completed'      => $dailyCompleted,
            'total7Days'     => $total7Days,
            'completed7Days' => $completed7Days,
            'avgPerDay'      => round($total7Days / 7, 1),
        ];

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'activeProducts',
            'todayDeals',
            'pendingReports',
            'pendingVerifications',
            'productSummary',
            'recentReports',
            'pendingProducts',
            'recentProducts',
            'chartData'
        ));
    }
}
