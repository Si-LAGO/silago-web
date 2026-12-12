@extends('admin.layout.app')
@section('title', 'Dashboard')

@section('content')
@php
    $reasonLabel = [
        'seller_unresponsive'   => 'Penjual tidak merespons',
        'item_not_as_described' => 'Barang tidak sesuai deskripsi',
        'payment_issue'         => 'Masalah pembayaran',
        'fake_product'          => 'Barang palsu',
        'inappropriate_content' => 'Konten tidak pantas',
        'scam'                  => 'Penipuan',
        'other'                 => 'Lainnya',
    ];

    $kpiCards = [
        [
            'label' => 'Total Pengguna',
            'value' => $totalUsers ?? 0,
            'desc'  => 'Akun terdaftar',
            'href'  => route('admin.users.index'),
            'icon'  => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label' => 'Barang Aktif',
            'value' => $activeProducts ?? 0,
            'desc'  => 'Tersedia & terverifikasi',
            'href'  => route('admin.stock.index', ['status' => 'available']),
            'icon'  => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        ],
        [
            'label' => 'Perlu Verifikasi',
            'value' => $pendingVerifications ?? 0,
            'desc'  => 'Antrean barang baru',
            'href'  => route('admin.verification.index', ['status' => 'pending']),
            'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'label' => 'Laporan Masuk',
            'value' => $pendingReports ?? 0,
            'desc'  => 'Belum ditangani',
            'href'  => route('admin.reports.index', ['status' => 'pending']),
            'icon'  => 'M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-3-2-2 2-2-2-2 2-2-2-3 2V6a2 2 0 012-2z',
        ],
        [
            'label' => 'Transaksi Hari Ini',
            'value' => $todayDeals ?? 0,
            'desc'  => 'Kesepakatan baru hari ini',
            'href'  => route('admin.transactions.index'),
            'icon'  => 'M3 10h18M7 15h1m4 0h1M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z',
        ],
    ];

    $totalProd = max(1, (int) ($productSummary['total'] ?? 0));
    $statusRows = [
        [
            'label' => 'Tersedia (Aktif)',
            'count' => $productSummary['available'] ?? 0,
            'bar'   => 'bg-brand-700',
            'dot'   => 'bg-brand-700',
            'href'  => route('admin.stock.index', ['status' => 'available']),
        ],
        [
            'label' => 'Menunggu Verifikasi',
            'count' => $productSummary['pending'] ?? 0,
            'bar'   => 'bg-slate-400',
            'dot'   => 'bg-slate-400',
            'href'  => route('admin.verification.index', ['status' => 'pending']),
        ],
        [
            'label' => 'Dipesan (Dalam Deal)',
            'count' => $productSummary['reserved'] ?? 0,
            'bar'   => 'bg-emerald-400',
            'dot'   => 'bg-emerald-400',
            'href'  => route('admin.stock.index', ['status' => 'reserved']),
        ],
        [
            'label' => 'Terjual',
            'count' => $productSummary['sold'] ?? 0,
            'bar'   => 'bg-slate-700',
            'dot'   => 'bg-slate-700',
            'href'  => route('admin.stock.index', ['status' => 'out']),
        ],
        [
            'label' => 'Ditolak',
            'count' => $productSummary['rejected'] ?? 0,
            'bar'   => 'bg-slate-300',
            'dot'   => 'bg-slate-300',
            'href'  => route('admin.verification.index', ['status' => 'rejected']),
        ],
    ];

    $productBadge = function ($product): array {
        if ($product->verification_status === 'pending') {
            return ['label' => 'Menunggu Verifikasi', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
        }
        if ($product->verification_status === 'rejected') {
            return ['label' => 'Ditolak', 'class' => 'bg-slate-100 text-slate-500 border-slate-200'];
        }
        return match ($product->status) {
            'available' => ['label' => 'Tersedia', 'class' => 'bg-brand-50 text-brand-700 border-brand-200'],
            'reserved'  => ['label' => 'Dipesan',  'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'sold'      => ['label' => 'Terjual',  'class' => 'bg-slate-100 text-ink border-slate-200'],
            default     => ['label' => 'Nonaktif', 'class' => 'bg-slate-100 text-faint border-slate-200'],
        };
    };
@endphp

<div class="space-y-5 sm:space-y-6">

    {{-- Header halaman — bersih tanpa pengulangan badge warna-warni --}}
    <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-extrabold tracking-[-0.4px] text-ink sm:text-[22px]">Dashboard</h1>
            <p class="mt-0.5 text-[13px] text-muted">Ringkasan aktivitas, moderasi barang, dan transaksi SILAGO</p>
        </div>
        <p class="text-xs font-medium text-faint">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- 5 KPI Cards seragam, semua bisa diklik langsung ke halamannya --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-3.5 xl:grid-cols-5">
        @foreach($kpiCards as $card)
            <a href="{{ $card['href'] }}"
               class="group flex flex-col justify-between rounded-xl border border-line bg-white p-4 shadow-card
                      transition-all duration-150 hover:border-brand-300 hover:bg-brand-50/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 sm:p-4.5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-semibold leading-snug text-muted group-hover:text-ink">{{ $card['label'] }}</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700 transition-colors group-hover:bg-brand-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                        </svg>
                    </span>
                </div>

                <div class="mt-3 flex items-baseline justify-between gap-2">
                    <p class="text-2xl font-extrabold leading-none tracking-[-0.6px] tabular-nums text-ink sm:text-[28px]">
                        {{ number_format($card['value'], 0, ',', '.') }}
                    </p>
                    <svg class="h-4 w-4 shrink-0 text-slate-300 transition-transform duration-150 group-hover:translate-x-0.5 group-hover:text-brand-700"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>

                <p class="mt-2 truncate text-[11px] text-faint">{{ $card['desc'] }}</p>
            </a>
        @endforeach
    </div>

    {{-- Baris 2: Grafik Transaksi 7 Hari + Ringkasan Status Barang --}}
    <div class="grid min-w-0 grid-cols-1 gap-4 xl:grid-cols-12">

        {{-- Grafik Transaksi 7 Hari --}}
        <div class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-card sm:p-5 xl:col-span-7">
            <div class="flex flex-col gap-3 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Tren Transaksi 7 Hari</h2>
                    <p class="mt-0.5 text-xs text-muted">Jumlah transaksi baru dan selesai per hari</p>
                </div>

                <div class="flex items-center gap-4 text-xs">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-faint">Total 7 Hari</p>
                        <p class="mt-0.5 text-base font-extrabold tabular-nums text-ink">{{ $chartData['total7Days'] ?? 0 }}</p>
                    </div>
                    <div class="h-7 w-px bg-line"></div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-faint">Selesai</p>
                        <p class="mt-0.5 text-base font-extrabold tabular-nums text-brand-700">{{ $chartData['completed7Days'] ?? 0 }}</p>
                    </div>
                    <div class="h-7 w-px bg-line"></div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-faint">Rata-rata</p>
                        <p class="mt-0.5 text-base font-extrabold tabular-nums text-ink">{{ $chartData['avgPerDay'] ?? 0 }}<span class="text-[11px] font-medium text-faint">/hr</span></p>
                    </div>
                </div>
            </div>

            <div class="relative mt-4 h-56 sm:h-64">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>

        {{-- Ringkasan Status Barang --}}
        <div class="flex min-w-0 flex-col justify-between rounded-xl border border-line bg-white p-4 shadow-card sm:p-5 xl:col-span-5">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Komposisi Status Barang</h2>
                        <p class="mt-0.5 text-xs text-muted">Total {{ number_format($productSummary['total'] ?? 0, 0, ',', '.') }} barang terdaftar</p>
                    </div>
                    <a href="{{ route('admin.stock.index') }}"
                       class="text-xs font-semibold text-brand-700 transition hover:text-brand-900">
                        Kelola →
                    </a>
                </div>

                {{-- Proporsi visual stacked bar --}}
                <div class="mt-4 flex h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                    @foreach($statusRows as $row)
                        @php $pct = ($productSummary['total'] ?? 0) > 0 ? ($row['count'] / $totalProd) * 100 : 0; @endphp
                        @if($pct > 0)
                            <div class="{{ $row['bar'] }} h-full transition-all" style="width: {{ round($pct, 2) }}%" title="{{ $row['label'] }}: {{ $row['count'] }}"></div>
                        @endif
                    @endforeach
                </div>

                {{-- Daftar status yang bisa diklik --}}
                <div class="mt-4 divide-y divide-slate-100">
                    @foreach($statusRows as $row)
                        @php $pct = ($productSummary['total'] ?? 0) > 0 ? round(($row['count'] / $totalProd) * 100) : 0; @endphp
                        <a href="{{ $row['href'] }}"
                           class="group flex items-center justify-between gap-3 py-2.5 text-xs transition hover:text-brand-700">
                            <span class="flex min-w-0 items-center gap-2.5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $row['dot'] }}"></span>
                                <span class="truncate font-medium text-ink group-hover:text-brand-700">{{ $row['label'] }}</span>
                            </span>
                            <span class="flex shrink-0 items-center gap-2 tabular-nums">
                                <span class="font-bold text-ink">{{ number_format($row['count'], 0, ',', '.') }}</span>
                                <span class="w-9 text-right text-[11px] text-faint">{{ $pct }}%</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3: Antrean Verifikasi Barang + Laporan Terbaru (Card List, TANPA Tabel) --}}
    <div class="grid min-w-0 grid-cols-1 gap-4 lg:grid-cols-2">

        {{-- Barang Perlu Verifikasi --}}
        <section class="flex min-w-0 flex-col rounded-xl border border-line bg-white shadow-card">
            <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3.5 sm:px-5">
                <div class="min-w-0">
                    <h2 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Perlu Verifikasi</h2>
                    <p class="mt-0.5 truncate text-xs text-muted">Barang terbaru yang menunggu persetujuan admin</p>
                </div>
                <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}"
                   class="shrink-0 rounded-md border border-line px-2.5 py-1.5 text-[11px] font-semibold text-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                    Lihat semua
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($pendingProducts ?? [] as $item)
                    @php $thumb = $item->images->first(); @endphp
                    <a href="{{ route('admin.verification.index', ['status' => 'pending', 'q' => $item->name]) }}"
                       class="group flex items-center gap-3 px-4 py-3 transition hover:bg-slate-50/80 sm:px-5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-slate-50">
                            @if($thumb)
                                <img src="{{ $thumb->url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <svg class="h-5 w-5 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="truncate text-[13px] font-semibold text-ink group-hover:text-brand-700">{{ $item->name }}</p>
                                @if($item->scan_result === 'flagged')
                                    <span class="shrink-0 rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-ink">
                                        Ditandai scan
                                    </span>
                                @endif
                            </div>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ $item->seller->name ?? 'Penjual' }} · {{ $item->category->name ?? 'Umum' }} · {{ $item->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-[13px] font-bold tabular-nums text-ink">Rp{{ number_format((float) $item->price, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-[11px] font-medium text-brand-700">Tinjau →</p>
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-[13px] font-semibold text-ink">Antrean verifikasi kosong</p>
                        <p class="mt-1 text-xs text-faint">Semua barang yang masuk sudah diverifikasi.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Laporan Terbaru --}}
        <section class="flex min-w-0 flex-col rounded-xl border border-line bg-white shadow-card">
            <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3.5 sm:px-5">
                <div class="min-w-0">
                    <h2 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Laporan Terbaru</h2>
                    <p class="mt-0.5 truncate text-xs text-muted">Laporan pelanggaran yang belum ditangani</p>
                </div>
                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                   class="shrink-0 rounded-md border border-line px-2.5 py-1.5 text-[11px] font-semibold text-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                    Lihat semua
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($recentReports ?? [] as $report)
                    @php
                        $reporter = $report->reporter;
                        $product  = $report->product;
                        $thumb    = $product?->images->first();
                    @endphp
                    <a href="{{ route('admin.reports.index', ['q' => $report->id]) }}"
                       class="group flex items-center gap-3 px-4 py-3 transition hover:bg-slate-50/80 sm:px-5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-slate-50">
                            @if($thumb)
                                <img src="{{ $thumb->url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <span class="text-xs font-bold text-muted">
                                    {{ strtoupper(mb_substr($reporter->name ?? 'L', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[13px] font-semibold text-ink group-hover:text-brand-700">
                                {{ $product->name ?? ($report->reportedUser->name ?? 'Target laporan') }}
                            </p>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ $reasonLabel[$report->reason] ?? \Illuminate\Support\Str::headline($report->reason ?? '-') }}
                            </p>
                            <p class="mt-0.5 truncate text-[11px] text-faint">
                                Pelapor: {{ $reporter->name ?? 'Pengguna' }} · {{ $report->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        <span class="shrink-0 text-[11px] font-semibold text-brand-700">Tinjau →</span>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-[13px] font-semibold text-ink">Belum ada laporan menunggu</p>
                        <p class="mt-1 text-xs text-faint">Semua laporan pelanggaran sudah ditangani.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Baris 4: Daftar Status Barang Terkini (Grid Card, bukan tabel) --}}
    <section class="rounded-xl border border-line bg-white shadow-card">
        <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3.5 sm:px-5">
            <div class="min-w-0">
                <h2 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Status Barang Terkini</h2>
                <p class="mt-0.5 truncate text-xs text-muted">Pembaruan terakhir barang di katalog SILAGO</p>
            </div>
            <a href="{{ route('admin.stock.index') }}"
               class="shrink-0 rounded-md border border-line px-2.5 py-1.5 text-[11px] font-semibold text-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                Semua barang
            </a>
        </div>

        @if(($recentProducts ?? collect())->isNotEmpty())
            <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-3">
                @foreach($recentProducts as $prod)
                    @php
                        $thumb = $prod->images->first();
                        $badge = $productBadge($prod);
                    @endphp
                    <a href="{{ route('admin.stock.index', ['q' => $prod->name]) }}"
                       class="group flex items-center gap-3 rounded-lg border border-line p-3 transition hover:border-brand-300 hover:bg-brand-50/20">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-md border border-line bg-slate-50">
                            @if($thumb)
                                <img src="{{ $thumb->url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <svg class="h-5 w-5 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[13px] font-semibold text-ink group-hover:text-brand-700">{{ $prod->name }}</p>
                            <p class="mt-0.5 truncate text-[11px] text-muted">
                                {{ $prod->seller->name ?? 'Penjual' }} · Rp{{ number_format((float) $prod->price, 0, ',', '.') }}
                            </p>
                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <span class="inline-flex rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                                <span class="text-[10px] text-faint">{{ $prod->updated_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="px-5 py-10 text-center">
                <p class="text-[13px] font-semibold text-ink">Belum ada barang terdaftar</p>
                <p class="mt-1 text-xs text-faint">Barang yang diunggah pengguna akan muncul di sini.</p>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const el = document.getElementById('transactionChart');
        if (!el) return;

        const chartData = {!! json_encode($chartData ?? ['labels' => [], 'fullDates' => [], 'data' => [], 'completed' => []], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
        const ctx = el.getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(22, 101, 52, 0.22)');
        gradient.addColorStop(1, 'rgba(22, 101, 52, 0.01)');

        const maxVal = Math.max(4, ...chartData.data, ...chartData.completed);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Total Transaksi',
                        data: chartData.data,
                        borderColor: '#166534',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#166534',
                        pointBorderWidth: 2
                    },
                    {
                        label: 'Selesai',
                        data: chartData.completed,
                        borderColor: '#64748b',
                        backgroundColor: 'transparent',
                        borderWidth: 1.75,
                        borderDash: [4, 4],
                        fill: false,
                        tension: 0.35,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#64748b',
                        pointBorderWidth: 1.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        align: 'start',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 16,
                            color: '#475569',
                            font: { size: 11, weight: '600' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            title: function (items) {
                                const idx = items[0]?.dataIndex ?? 0;
                                return chartData.fullDates[idx] || items[0]?.label || '';
                            },
                            label: function (ctx) {
                                return ' ' + ctx.dataset.label + ': ' + ctx.parsed.y + ' transaksi';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: maxVal + 1,
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            color: '#f1f5f9',
                            drawBorder: false
                        },
                        border: { display: false }
                    },
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 }
                        },
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
