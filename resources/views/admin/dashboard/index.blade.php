@extends('admin.layout.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-5">

    {{-- Page header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-[22px] font-extrabold leading-tight tracking-[-0.5px] text-ink">Dashboard</h1>
            <p class="mt-1 text-sm text-muted">Ringkasan aktivitas dan moderasi SILAGO</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if(($pendingVerifications ?? 0) > 0)
                <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2
                          text-[11px] font-bold uppercase tracking-[0.5px] text-amber-700
                          transition hover:border-amber-300 hover:bg-amber-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    {{ $pendingVerifications }} menunggu verifikasi
                </a>
            @endif
            @if(($pendingReports ?? 0) > 0)
                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2
                          text-[11px] font-bold uppercase tracking-[0.5px] text-red-700
                          transition hover:border-red-300 hover:bg-red-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                    {{ $pendingReports }} laporan perlu tindakan
                </a>
            @endif
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total pengguna --}}
        <div class="group rounded-xl border border-line bg-white p-5 shadow-card
                    transition duration-200 hover:border-slate-300 hover:shadow-lift">
            <div class="flex items-start justify-between">
                <p class="text-[11px] font-bold uppercase tracking-[0.7px] text-faint">Total Pengguna</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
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
        <div class="group rounded-xl border border-line bg-white p-5 shadow-card
                    transition duration-200 hover:border-slate-300 hover:shadow-lift">
            <div class="flex items-start justify-between">
                <p class="text-[11px] font-bold uppercase tracking-[0.7px] text-faint">Barang Aktif</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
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
        <div class="group rounded-xl border border-line bg-white p-5 shadow-card
                    transition duration-200 hover:border-slate-300 hover:shadow-lift">
            <div class="flex items-start justify-between">
                <p class="text-[11px] font-bold uppercase tracking-[0.7px] text-faint">Transaksi Hari Ini</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-[28px] font-extrabold leading-none tracking-[-0.9px] tabular-nums text-ink">
                {{ number_format($todayDeals ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-muted">Transaksi baru dibuat hari ini</p>
        </div>

        {{-- Laporan — dibedakan kalau ada yang perlu ditangani --}}
        <div class="group relative overflow-hidden rounded-xl border border-line bg-white p-5 shadow-card
                    transition duration-200 hover:border-slate-300 hover:shadow-lift
                    {{ ($pendingReports ?? 0) > 0 ? 'border-l-[3px] border-l-red-500' : '' }}">
            <div class="flex items-start justify-between">
                <p class="text-[11px] font-bold uppercase tracking-[0.7px] text-faint">Laporan Belum Ditangani</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg
                             {{ ($pendingReports ?? 0) > 0 ? 'bg-red-50 text-red-600' : 'bg-slate-100 text-slate-400' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-[28px] font-extrabold leading-none tracking-[-0.9px] tabular-nums
                      {{ ($pendingReports ?? 0) > 0 ? 'text-red-600' : 'text-ink' }}">
                {{ number_format($pendingReports ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs {{ ($pendingReports ?? 0) > 0 ? 'font-semibold text-red-600' : 'text-muted' }}">
                {{ ($pendingReports ?? 0) > 0 ? 'Perlu ditinjau segera' : 'Tidak ada antrian' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">

        {{-- Recent reports --}}
        <div class="overflow-hidden rounded-xl border border-line bg-white shadow-card xl:col-span-2">

            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <div>
                    <h3 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Laporan Terbaru</h3>
                    <p class="mt-0.5 text-xs text-muted">Laporan pelanggaran yang belum ditangani</p>
                </div>
                <a href="{{ route('admin.reports.index') }}"
                   class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5
                          text-[11px] font-bold uppercase tracking-[0.5px] text-brand-700
                          transition hover:bg-brand-50">
                    Lihat semua
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Pelapor</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Target</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Alasan</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Waktu</th>
                            <th class="px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Status</th>
                            <th class="px-5 py-2.5 text-right text-[10px] font-bold uppercase tracking-[0.7px] text-faint">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentReports ?? [] as $report)
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-[13px] font-semibold text-ink">{{ $report->reporter->name ?? 'User' }}</td>
                                <td class="px-5 py-3 text-[13px] text-ink">{{ $report->product->name ?? ($report->reportedUser->name ?? '-') }}</td>
                                <td class="max-w-[220px] truncate px-5 py-3 text-[13px] text-muted">{{ $report->reason ?? '-' }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-xs text-faint">{{ $report->created_at ? $report->created_at->diffForHumans() : '-' }}</td>
                                <td class="px-5 py-3">
                                    @if($report->status === 'pending')
                                        <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.5px] text-red-700">Pending</span>
                                    @elseif($report->status === 'resolved')
                                        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.5px] text-emerald-700">Selesai</span>
                                    @elseif($report->status === 'dismissed')
                                        <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.5px] text-slate-500">Ditolak</span>
                                    @else
                                        <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.5px] text-slate-500">{{ $report->status ?? '-' }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.reports.index', ['q' => $report->id]) }}"
                                       class="text-[13px] font-bold text-brand-700 transition hover:text-brand-800">Tinjau</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center">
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
                <div class="border-t border-line px-5 py-3">
                    {{ $recentReports->links() }}
                </div>
            @endif
        </div>

        {{-- Chart --}}
        <div class="rounded-xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4">
                <h3 class="text-[15px] font-bold tracking-[-0.2px] text-ink">Transaksi 7 Hari</h3>
                <p class="mt-0.5 text-xs text-muted">Jumlah transaksi per hari</p>
            </div>
            <canvas id="transactionChart" height="220"></canvas>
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
                    label: 'Jumlah Transaksi',
                    data: data.data.length ? data.data : [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: '#166534',
                    hoverBackgroundColor: '#14532d',
                    borderRadius: 6,
                    maxBarThickness: 26
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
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
