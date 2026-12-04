@extends('admin.layout.app')
@section('title', 'Dashboard')

@section('content')
@php
    // Terjemahan kode alasan laporan -> teks yang bisa dibaca admin
    $reasonLabel = [
        'seller_unresponsive'   => 'Penjual tidak merespons',
        'item_not_as_described' => 'Barang tidak sesuai deskripsi',
        'payment_issue'         => 'Masalah pembayaran',
        'fake_product'          => 'Barang palsu',
        'inappropriate_content' => 'Konten tidak pantas',
        'scam'                  => 'Penipuan',
        'other'                 => 'Lainnya',
    ];

    $statusStyle = [
        'pending'   => ['label' => 'Menunggu', 'class' => 'border-red-200 bg-red-50 text-red-700'],
        'reviewed'  => ['label' => 'Ditinjau', 'class' => 'border-amber-200 bg-amber-50 text-amber-700'],
        'resolved'  => ['label' => 'Selesai',  'class' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
        'dismissed' => ['label' => 'Ditolak',  'class' => 'border-slate-200 bg-slate-100 text-slate-600'],
    ];

    $hasPending = ($pendingReports ?? 0) > 0;
@endphp

<div class="space-y-5 sm:space-y-6">

    {{-- Page header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between sm:gap-4">
        <div>
            <h1 class="text-[22px] font-extrabold leading-tight tracking-[-0.5px] text-ink">Dashboard</h1>
            <p class="mt-1 text-sm text-muted">Ringkasan aktivitas dan moderasi SILAGO</p>
        </div>

        <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap">
            @if(($pendingVerifications ?? 0) > 0)
                <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-md bg-amber-500 px-3 py-2
                          text-[11px] font-bold uppercase tracking-[0.4px] text-white
                          transition hover:bg-amber-600">
                    {{ $pendingVerifications }} menunggu verifikasi
                </a>
            @endif
            @if($hasPending)
                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-md bg-red-600 px-3 py-2
                          text-[11px] font-bold uppercase tracking-[0.4px] text-white
                          transition hover:bg-red-700">
                    {{ $pendingReports }} laporan perlu tindakan
                </a>
            @endif
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">

        {{-- Total pengguna --}}
        <div class="rounded-xl border border-line bg-white p-4 shadow-card transition-colors hover:border-slate-300 sm:p-5">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold text-muted">Total pengguna</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-[28px] font-extrabold leading-none tracking-[-0.9px] tabular-nums text-ink">
                {{ number_format($totalUsers ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-muted">Akun mahasiswa &amp; umum terdaftar</p>
        </div>

        {{-- Barang aktif --}}
        <div class="rounded-xl border border-line bg-white p-4 shadow-card transition-colors hover:border-slate-300 sm:p-5">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold text-muted">Barang aktif</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-[28px] font-extrabold leading-none tracking-[-0.9px] tabular-nums text-ink">
                {{ number_format($activeProducts ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-muted">Tersedia &amp; sudah terverifikasi</p>
        </div>

        {{-- Transaksi hari ini --}}
        <div class="rounded-xl border border-line bg-white p-4 shadow-card transition-colors hover:border-slate-300 sm:p-5">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold text-muted">Transaksi hari ini</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-[28px] font-extrabold leading-none tracking-[-0.9px] tabular-nums text-ink">
                {{ number_format($todayDeals ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-muted">Transaksi baru dibuat hari ini</p>
        </div>

        {{-- Laporan --}}
        <div class="relative overflow-hidden rounded-xl border border-line bg-white p-4 shadow-card transition-colors hover:border-slate-300 sm:p-5
                    {{ $hasPending ? 'border-l-[3px] border-l-red-500' : '' }}">
            <div class="flex items-start justify-between">
                <p class="text-[11px] font-bold uppercase tracking-[0.7px] text-faint">Laporan Belum Ditangani</p>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl
                             {{ $hasPending ? 'bg-red-50 text-red-600' : 'bg-slate-100 text-slate-400' }}">
                    <svg class="h-[26px] w-[26px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-[28px] font-extrabold leading-none tracking-[-0.9px] tabular-nums
                      {{ $hasPending ? 'text-red-600' : 'text-ink' }}">
                {{ number_format($pendingReports ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs {{ $hasPending ? 'font-semibold text-red-600' : 'text-muted' }}">
                {{ $hasPending ? 'Perlu ditinjau segera' : 'Tidak ada antrian' }}
            </p>
        </div>
    </div>

    <div class="grid min-w-0 grid-cols-1 gap-4 xl:grid-cols-3">

        {{-- Recent reports --}}
        <div class="min-w-0 overflow-hidden rounded-xl border border-line bg-white shadow-card xl:col-span-2">

            <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-4 sm:px-5">
                <div>
                    <h3 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Laporan Terbaru</h3>
                    <p class="mt-0.5 text-xs text-muted">Laporan pelanggaran yang belum ditangani</p>
                </div>
                <a href="{{ route('admin.reports.index') }}"
                   class="inline-flex shrink-0 items-center gap-1 rounded-md border border-line px-2.5 py-2 sm:py-1.5
                          text-[10px] font-bold uppercase tracking-[0.5px] text-muted
                          transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                    Lihat semua
                    <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            {{-- Compact cards on phones; full table from tablet widths upward. --}}
            <div class="divide-y divide-line sm:hidden">
                @forelse($recentReports ?? [] as $report)
                    @php
                        $reporter = $report->reporter;
                        $product = $report->product;
                        $st = $statusStyle[$report->status] ?? ['label' => ucfirst($report->status ?? '-'), 'class' => 'border-slate-200 bg-slate-100 text-slate-600'];
                    @endphp
                    <article class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $product->name ?? ($report->reportedUser->name ?? 'Target tidak tersedia') }}</p>
                                <p class="mt-1 truncate text-xs text-muted">{{ $reporter->name ?? 'User' }} <span class="text-faint">· {{ $report->created_at ? $report->created_at->diffForHumans() : '-' }}</span></p>
                            </div>
                            <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-bold {{ $st['class'] }}">{{ $st['label'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                            <p class="min-w-0 truncate text-xs text-muted">{{ $reasonLabel[$report->reason] ?? \Illuminate\Support\Str::headline($report->reason ?? '-') }}</p>
                            <a href="{{ route('admin.reports.index', ['q' => $report->id]) }}" class="shrink-0 rounded-md border border-line px-3 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-50">
                                {{ in_array($report->status, ['resolved', 'dismissed']) ? 'Lihat' : 'Tinjau' }}
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-sm font-semibold text-muted">Belum ada laporan</p>
                        <p class="mt-1 text-xs text-faint">Semua laporan sudah ditangani.</p>
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full text-left">
                    <thead class="border-b border-line bg-slate-50/70">
                        <tr>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Pelapor</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Target</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Alasan</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Status</th>
                            <th class="px-5 py-2.5 text-right text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentReports ?? [] as $report)
                            @php
                                $reporter = $report->reporter;
                                $product  = $report->product;
                                $thumb    = $product?->images->first();
                                $st       = $statusStyle[$report->status] ?? ['label' => ucfirst($report->status ?? '-'), 'class' => 'border-slate-200 bg-slate-100 text-slate-600'];
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">

                                {{-- Pelapor --}}
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden
                                                    rounded-full border border-line bg-brand-50 text-[11px] font-bold text-brand-700">
                                            @if($reporter && ($reporter->profile_photo || $reporter->avatar))
                                                <img src="{{ $reporter->avatar_url }}" alt="" class="h-full w-full object-cover">
                                            @else
                                                {{ strtoupper(mb_substr($reporter->name ?? 'U', 0, 1)) }}
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-[13px] font-semibold leading-tight text-ink">
                                                {{ $reporter->name ?? 'User' }}
                                            </p>
                                            <p class="mt-0.5 truncate text-[11px] leading-tight text-faint">
                                                {{ $reporter->email ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Target --}}
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden
                                                    rounded-md border border-line bg-slate-50">
                                            @if($thumb)
                                                <img src="{{ $thumb->url }}" alt="" class="h-full w-full object-cover">
                                            @else
                                                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-[13px] font-semibold leading-tight text-ink">
                                                {{ $product->name ?? ($report->reportedUser->name ?? '-') }}
                                            </p>
                                            <p class="mt-0.5 truncate text-[11px] leading-tight text-faint">
                                                {{ $report->created_at ? $report->created_at->diffForHumans() : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Alasan --}}
                                <td class="max-w-[200px] px-5 py-3">
                                    <p class="truncate text-[13px] text-muted">
                                        {{ $reasonLabel[$report->reason] ?? \Illuminate\Support\Str::headline($report->reason ?? '-') }}
                                    </p>
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.5px] {{ $st['class'] }}">
                                        {{ $st['label'] }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.reports.index', ['q' => $report->id]) }}"
                                       class="inline-flex items-center gap-1 rounded-md border border-line bg-white px-2.5 py-1.5
                                              text-[10px] font-bold uppercase tracking-[0.4px] text-brand-700
                                              transition hover:border-brand-200 hover:bg-brand-50">
                                        {{ in_array($report->status, ['resolved', 'dismissed']) ? 'Lihat' : 'Tinjau' }}
                                        <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-14 text-center">
                                    <svg class="mx-auto mb-3 h-9 w-9 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-[13px] font-semibold text-muted">Belum ada laporan</p>
                                    <p class="mt-1 text-xs text-faint">Semua laporan sudah ditangani.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(isset($recentReports) && method_exists($recentReports, 'links'))
                <div class="border-t border-line px-4 py-3 sm:px-5">
                    {{ $recentReports->links() }}
                </div>
            @endif
        </div>

        {{-- Chart --}}
        <div class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-card sm:p-5">
            <div class="mb-4">
                <h3 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Transaksi 7 Hari</h3>
                <p class="mt-0.5 text-xs text-muted">Jumlah transaksi per hari</p>
            </div>
            <div class="relative h-52 sm:h-60">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const el = document.getElementById('transactionChart');
        if (!el) return;
        const data = {!! json_encode($chartData ?? ['labels' => [], 'data' => []]) !!};

        new Chart(el.getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.labels.length ? data.labels : ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Transaksi',
                    data: data.data.length ? data.data : [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: '#166534',
                    hoverBackgroundColor: '#14532d',
                    borderRadius: 4,
                    maxBarThickness: 22
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 6,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 },
                        grid: { color: '#f1f5f9', drawBorder: false }
                    },
                    x: {
                        ticks: { color: '#94a3b8', font: { size: 11 } },
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
