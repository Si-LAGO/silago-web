@extends('admin.layout.app')
@section('title', 'Detail Transaksi')

@section('content')
<div class="space-y-6">

    {{-- Navigasi Kembali --}}
    <div>
        <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-line text-xs sm:text-sm font-medium text-muted hover:text-ink hover:bg-gray-50 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Kembali ke Daftar Transaksi
        </a>
    </div>

    {{-- Card Utama: Header, Pembeli & Penjual, Barang --}}
    <div class="bg-white rounded-xl border border-line shadow-sm overflow-hidden">

        {{-- Header Transaksi --}}
        <div class="px-6 py-5 border-b border-line bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">Detail Transaksi</span>
                    <span class="font-mono text-xs font-semibold px-2.5 py-0.5 rounded-md bg-white text-ink border border-gray-200">
                        #TRX-{{ str_pad($deal->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-ink mt-1">
                    {{ $deal->product->name ?? 'Transaksi #'.$deal->id }}
                </h1>
                <p class="text-xs text-muted mt-1">
                    Dibuat pada {{ !empty($deal->created_at) ? \Carbon\Carbon::parse($deal->created_at)->format('d M Y, H:i') : '-' }}
                </p>
            </div>

            <div class="self-start sm:self-center">
                @if(in_array($deal->status, ['canceled', 'cancelled'], true))
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 border border-red-200 px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-red-700">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>Dibatalkan
                    </span>
                @elseif($deal->status === 'completed')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 border border-green-200 px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-green-700">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>Selesai
                    </span>
                @elseif($deal->status === 'dispute')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 border border-orange-200 px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-orange-700">
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>Sengketa
                    </span>
                @elseif($deal->status === 'negotiating')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-amber-700">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>Negosiasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-blue-700">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>Berjalan
                    </span>
                @endif
            </div>
        </div>

        {{-- Informasi Pembeli & Penjual --}}
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex items-center gap-3.5 p-4 rounded-xl border border-line bg-page/50">
                <img src="{{ $deal->buyer->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($deal->buyer->name ?? 'Buyer').'&background=E5E7EB&color=374151' }}" alt="Avatar Pembeli" class="w-12 h-12 rounded-full object-cover border border-line shrink-0">
                <div class="min-w-0">
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wide text-blue-700 bg-blue-50 px-2 py-0.5 rounded mb-1">Pembeli</span>
                    <div class="text-sm font-semibold text-ink truncate">{{ $deal->buyer->name ?? '-' }}</div>
                    <div class="text-xs text-muted truncate">{{ $deal->buyer->email ?? '-' }}</div>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 rounded-xl border border-line bg-page/50">
                <img src="{{ $deal->seller->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($deal->seller->name ?? 'Seller').'&background=E5E7EB&color=374151' }}" alt="Avatar Penjual" class="w-12 h-12 rounded-full object-cover border border-line shrink-0">
                <div class="min-w-0">
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wide text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded mb-1">Penjual</span>
                    <div class="text-sm font-semibold text-ink truncate">{{ $deal->seller->name ?? '-' }}</div>
                    <div class="text-xs text-muted truncate">{{ $deal->seller->email ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- Informasi Barang --}}
        <div class="px-6 py-5 border-t border-line">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-muted mb-3">Informasi Barang</h3>
            <div class="flex items-center gap-4">
                <img src="{{ $deal->product->image_url ?? 'https://via.placeholder.com/80' }}" alt="Produk" class="w-20 h-20 rounded-xl object-cover border border-line shrink-0">
                <div class="min-w-0">
                    <p class="text-sm sm:text-base font-semibold text-ink truncate">{{ $deal->product->name ?? '-' }}</p>
                    <p class="text-xs text-muted mt-1">Kategori: {{ $deal->product->category->name ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Transaksi & Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl border border-line shadow-sm p-6">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-muted mb-4">Detail Transaksi</h3>
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-muted">Jumlah</span>
                    <span class="font-semibold text-ink">{{ $deal->quantity ?? 0 }} unit</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-muted">Harga Disepakati</span>
                    <span class="font-semibold text-ink">{{ $deal->agreed_price ? 'Rp'.number_format($deal->agreed_price, 0, ',', '.') : '-' }}</span>
                </div>
                @if($deal->status === 'negotiating')
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Penawaran Terakhir</span>
                        <span class="font-semibold text-ink">{{ $deal->current_offer_price ? 'Rp'.number_format($deal->current_offer_price, 0, ',', '.') : '-' }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between gap-4">
                    <span class="text-muted">Metode Pembayaran</span>
                    <span>@include('admin.partials.payment-method', ['paymentMethod' => $deal->payment_method])</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-muted">Tanggal Disepakati</span>
                    <span class="font-semibold text-ink">{{ $deal->agreed_at?->format('d M Y H:i') ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-line shadow-sm p-6">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-muted mb-4">Status Transaksi</h3>
            <div class="space-y-3 text-sm">
                @if($deal->status === 'negotiating')
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
                        <span class="text-ink font-semibold">Sedang negosiasi harga</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Penawaran terakhir</span>
                        <span class="font-semibold text-ink">{{ $deal->current_offer_price ? 'Rp'.number_format($deal->current_offer_price, 0, ',', '.') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Menunggu</span>
                        <span class="font-semibold text-ink">Kesepakatan kedua pihak</span>
                    </div>
                @elseif(in_array($deal->status, ['agreed', 'active'], true))
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                        <span class="text-ink font-semibold">Transaksi disepakati</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Disepakati sejak</span>
                        <span class="font-semibold text-ink">{{ $deal->agreed_at?->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Menunggu</span>
                        <span class="font-semibold text-ink">Penyelesaian transaksi lewat QR</span>
                    </div>
                @elseif($deal->status === 'dispute')
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                        <span class="text-ink font-semibold">Dalam sengketa</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Status</span>
                        <span class="font-semibold text-ink">Menunggu keputusan admin</span>
                    </div>
                @elseif($deal->status === 'completed')
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        <span class="text-ink font-semibold">Transaksi selesai</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Selesai pada</span>
                        <span class="font-semibold text-ink">{{ $deal->completed_at?->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                @elseif(in_array($deal->status, ['cancelled', 'canceled'], true))
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                        <span class="text-ink font-semibold">Transaksi dibatalkan</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Dibatalkan pada</span>
                        <span class="font-semibold text-ink">{{ $deal->cancelled_at?->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-muted">Dibatalkan oleh</span>
                        <span class="font-semibold text-ink">{{ $deal->cancelledBy->name ?? 'Sistem' }}</span>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <span class="text-muted shrink-0">Alasan</span>
                        <span class="font-semibold text-ink text-right">{{ $deal->cancel_reason ?? '-' }}</span>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                        <span class="text-ink font-semibold">Transaksi berjalan</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Laporan Sengketa --}}
    @if($deal->status === 'dispute' && count($deal->reports ?? []) > 0)
        <div class="bg-white rounded-xl border border-line shadow-sm p-6">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-muted mb-4">Laporan Sengketa</h3>
            <div class="space-y-4">
                @foreach($deal->reports as $report)
                    <div class="bg-page p-4 rounded-xl border border-line">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <span class="text-sm font-semibold text-ink">{{ $report->type ?? 'Laporan' }}</span>
                            <span class="text-[11px] font-semibold uppercase tracking-wide bg-orange-100 text-orange-700 px-2 py-1 rounded">{{ $report->status ?? 'pending' }}</span>
                        </div>
                        <p class="text-sm text-muted">{{ $report->description ?? '-' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
