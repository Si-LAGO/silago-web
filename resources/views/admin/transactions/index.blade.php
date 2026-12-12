@extends('admin.layout.app')
@section('title', 'Transaksi & Sengketa')

@section('content')
<div x-data="{ showDeleteModal: false, deleteAction: '', deleteLabel: '' }" class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-ink">Transaksi &amp; Sengketa</h1>
            <p class="mt-1 text-sm text-muted">Pantau alur negosiasi, transaksi berjalan, hingga penyelesaian sengketa pengguna</p>
        </div>
        @if(isset($deals) && method_exists($deals, 'total'))
        <div class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-1.5 rounded-lg bg-white border border-line text-xs font-medium text-muted shadow-sm">
            <span class="h-2 w-2 rounded-full bg-green-500"></span>
            Total: <span class="font-bold text-ink">{{ $deals->total() }}</span> Transaksi
        </div>
        @endif
    </div>

    {{-- Card Utama --}}
    <div class="bg-white rounded-xl border border-line shadow-sm overflow-hidden">
        
        {{-- Bar Filter & Pencarian --}}
        <div class="border-b border-line px-4 py-3.5 sm:px-6 sm:py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-gray-50/40">
            <div class="no-scrollbar -mx-1 flex flex-nowrap gap-1.5 overflow-x-auto px-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
                <a href="?" class="shrink-0 whitespace-nowrap px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition {{ (!request('status') || request('status') === 'all') ? 'bg-brand text-white shadow-sm' : 'bg-white border border-line text-muted hover:bg-gray-100 hover:text-ink' }}">Semua</a>
                <a href="?status=negotiating" class="shrink-0 whitespace-nowrap px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition {{ request('status') === 'negotiating' ? 'bg-brand text-white shadow-sm' : 'bg-white border border-line text-muted hover:bg-gray-100 hover:text-ink' }}">Negosiasi</a>
                <a href="?status=berjalan" class="shrink-0 whitespace-nowrap px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition {{ request('status') === 'berjalan' ? 'bg-brand text-white shadow-sm' : 'bg-white border border-line text-muted hover:bg-gray-100 hover:text-ink' }}">Berjalan</a>
                <a href="?status=selesai" class="shrink-0 whitespace-nowrap px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition {{ request('status') === 'selesai' ? 'bg-brand text-white shadow-sm' : 'bg-white border border-line text-muted hover:bg-gray-100 hover:text-ink' }}">Selesai</a>
                <a href="?status=dispute" class="shrink-0 whitespace-nowrap px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition {{ request('status') === 'dispute' ? 'bg-brand text-white shadow-sm' : 'bg-white border border-line text-muted hover:bg-gray-100 hover:text-ink' }}">Sengketa</a>
                <a href="?status=canceled" class="shrink-0 whitespace-nowrap px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition {{ request('status') === 'canceled' ? 'bg-brand text-white shadow-sm' : 'bg-white border border-line text-muted hover:bg-gray-100 hover:text-ink' }}">Dibatalkan</a>
            </div>

            <form method="GET" action="" class="relative w-full lg:w-80">
                <input type="hidden" name="status" value="{{ request('status', '') }}">
                <svg class="w-4 h-4 text-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                </svg>
                <input type="text" name="q" placeholder="Cari ID, pembeli, penjual, barang..." class="w-full pl-10 pr-9 py-2 bg-white border border-line rounded-lg text-sm focus:outline-none focus:border-brand focus:ring-2 focus:ring-brand/20 transition" value="{{ request('q', '') }}">
                @if(request('q'))
                    <a href="?status={{ request('status', '') }}" title="Hapus pencarian" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink text-xs font-bold">✕</a>
                @endif
            </form>
        </div>

        {{-- Tabel Data Transaksi --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs font-semibold text-muted uppercase tracking-wider bg-page border-b border-line">
                    <tr>
                        <th class="px-5 py-3.5 whitespace-nowrap">ID Transaksi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Pembeli</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Penjual</th>
                        <th class="px-5 py-3.5">Barang</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Nilai Transaksi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Status</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($deals ?? [] as $deal)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-gray-100 text-ink border border-gray-200">
                                #TRX-{{ str_pad($deal->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap font-medium text-ink">
                            {{ $deal->buyer->name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap text-muted">
                            {{ $deal->seller->name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 font-medium text-ink max-w-xs truncate" title="{{ $deal->product->name ?? '-' }}">
                            {{ $deal->product->name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap font-semibold text-ink">
                            Rp {{ number_format($deal->agreed_price ?? $deal->current_offer_price ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if(in_array($deal->status, ['cancelled', 'canceled'], true))
                                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 border border-red-200 py-1 px-2.5 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Dibatalkan
                                </span>
                            @elseif($deal->status === 'completed')
                                <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 border border-green-200 py-1 px-2.5 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Selesai
                                </span>
                            @elseif($deal->status === 'dispute')
                                <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 border border-orange-200 py-1 px-2.5 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>Sengketa
                                </span>
                            @elseif($deal->status === 'negotiating')
                                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200 py-1 px-2.5 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Negosiasi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 py-1 px-2.5 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Berjalan
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.transactions.show', $deal->id) }}" class="inline-flex items-center gap-1.5 justify-center rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-green-700 active:scale-95">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-muted">
                                <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                                </svg>
                                <p class="text-sm font-medium text-ink">Belum ada data transaksi</p>
                                <p class="text-xs text-muted mt-0.5">Coba ubah filter status atau kata kunci pencarian.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if(isset($deals) && method_exists($deals, 'links'))
        <div class="px-6 py-4 border-t border-line bg-gray-50/40">
            {{ $deals->links() }}
        </div>
        @endif
    </div>

</div>
@endsection