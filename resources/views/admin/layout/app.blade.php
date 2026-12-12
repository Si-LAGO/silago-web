<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SILAGO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#166534',   // WAJIB: supaya `bg-brand`, `text-brand`, `border-brand`, `ring-brand` tetap jalan
                            50:  '#ebf4ee',
                            100: '#d7e9dd',
                            200: '#b0d3bd',
                            300: '#93c5a5',
                            500: '#1a7a3f',
                            600: '#186b37',
                            700: '#166534',
                            800: '#14532d',
                            900: '#0f3d22',
                        },
                        soft:  '#ebf4ee',
                        deep:  '#14532d',
                        ink:   '#0f172a',
                        muted: '#475569',
                        faint: '#64748b',
                        line:  '#e5e7eb',
                        page:  '#f8fafc',
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(15,23,42,0.04)',
                        lift: '0 8px 30px rgba(15,23,42,0.06)',
                    },
                }
            }
        }
    </script>
    <style>
        [x-cloak]{display:none !important;}
        .nav-scroll::-webkit-scrollbar{width:6px;}
        .nav-scroll::-webkit-scrollbar-track{background:transparent;}
        .nav-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:999px;}
        .no-scrollbar::-webkit-scrollbar{display:none;}
        .no-scrollbar{-ms-overflow-style:none;scrollbar-width:none;}
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

@php
    $navCounts = \Illuminate\Support\Facades\Cache::remember('admin:nav_counts', 30, fn () => [
        'reports' => \App\Models\Report::where('status', 'pending')->count(),
        'verifications' => \App\Models\Product::where('verification_status', 'pending')->count(),
    ]);
    $pendingReportsCount = $navCounts['reports'];
    $pendingVerificationCount = $navCounts['verifications'];
    $totalPendingNotif = $pendingReportsCount + $pendingVerificationCount;

    $menuGroups = [
        [
            'label' => 'Utama',
            'items' => [
                ['label' => 'Dashboard',  'route' => 'admin.dashboard',          'active' => 'admin.dashboard',      'badge' => null,                      'tone' => 'neutral', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
                ['label' => 'Verifikasi', 'route' => 'admin.verification.index', 'active' => 'admin.verification.*', 'badge' => $pendingVerificationCount, 'tone' => 'amber',   'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Laporan',    'route' => 'admin.reports.index',      'active' => 'admin.reports.*',      'badge' => $pendingReportsCount,      'tone' => 'red',     'icon' => 'M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-3-2-2 2-2-2-2 2-2-2-3 2V6a2 2 0 012-2z'],
            ],
        ],
        [
            'label' => 'Kelola',
            'items' => [
                ['label' => 'Pengguna',  'route' => 'admin.users.index',        'active' => 'admin.users.*',        'badge' => null, 'tone' => 'neutral', 'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0 3 3 0 016 0z'],
                ['label' => 'Barang',    'route' => 'admin.stock.index',        'active' => 'admin.stock.*',        'badge' => null, 'tone' => 'neutral', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                ['label' => 'Transaksi', 'route' => 'admin.transactions.index', 'active' => 'admin.transactions.*', 'badge' => null, 'tone' => 'neutral', 'icon' => 'M3 10h18M7 15h1m4 0h1M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
                ['label' => 'Kategori',  'route' => 'admin.categories.index',   'active' => 'admin.categories.*',   'badge' => null, 'tone' => 'neutral', 'icon' => 'M7 7h.01M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-5 5a2 2 0 01-2.82 0l-7-7A2 2 0 013 8V5a2 2 0 012-2z'],
            ],
        ],
        [
            'label' => 'Sistem',
            'items' => [
                ['label' => 'Audit Log', 'route' => 'admin.audit.index', 'active' => 'admin.audit.*', 'badge' => null, 'tone' => 'neutral', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ],
        ],
    ];

    if (auth()->check() && auth()->user()->role === 'admin') {
        $menuGroups[2]['items'][] = ['label' => 'Pengaturan', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'badge' => null, 'tone' => 'neutral', 'icon' => 'M10.325 4.317a1.724 1.724 0 013.35 0 1.724 1.724 0 002.573 1.066 1.724 1.724 0 012.37 2.37 1.724 1.724 0 001.065 2.572 1.724 1.724 0 010 3.35 1.724 1.724 0 00-1.066 2.573 1.724 1.724 0 01-2.37 2.37 1.724 1.724 0 00-2.572 1.065 1.724 1.724 0 01-3.35 0 1.724 1.724 0 00-2.573-1.066 1.724 1.724 0 01-2.37-2.37 1.724 1.724 0 00-1.065-2.572 1.724 1.724 0 010-3.35 1.724 1.724 0 001.066-2.573 1.724 1.724 0 012.37-2.37 1.724 1.724 0 002.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z'];
    }

    $userName = auth()->user()->name ?? 'Administrator';
    $userRole = auth()->user()->role ?? 'admin';

    $badgeTone = [
        'amber'   => 'bg-amber-500 text-white',
        'red'     => 'bg-red-500 text-white',
        'neutral' => 'bg-white/10 text-white',
    ];
@endphp

<body class="overflow-x-hidden bg-page font-sans text-ink antialiased">
<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="relative min-h-screen">

    {{-- SIDEBAR — hijau sangat gelap (brand-900), bukan hitam, bukan hijau terang --}}
    <aside class="fixed inset-y-0 left-0 z-30 flex w-[256px] flex-col bg-brand-900 text-[#e9f1ec]
                  transition-transform duration-300 ease-in-out"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Brand --}}
        <div class="flex h-16 shrink-0 items-center gap-2.5 border-b border-white/[0.09] px-5">
            <span class="text-[19px] font-extrabold leading-none tracking-[-0.5px] text-white">SILAGO</span>
            <span class="rounded border border-emerald-300/25 bg-emerald-300/10 px-1.5 py-[2px]
                         text-[9px] font-bold uppercase leading-[14px] tracking-[0.6px] text-emerald-200">
                {{ $userRole }}
            </span>
            <button @click="sidebarOpen = false"
                    class="ml-auto rounded-md p-1.5 text-[#9ab8a8] transition hover:bg-white/[0.07] hover:text-white lg:hidden"
                    aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Menu --}}
        <nav class="nav-scroll flex-1 overflow-y-auto px-2.5 py-3">
            @foreach($menuGroups as $group)
                @if(!empty($group['items']))
                    <p class="px-2.5 pb-1.5 pt-4 text-[10px] font-bold uppercase tracking-[1px] text-[#6f9080] first:pt-1">
                        {{ $group['label'] }}
                    </p>

                    <div class="space-y-[2px]">
                        @foreach($group['items'] as $m)
                            @php $active = request()->routeIs($m['active']); @endphp
                            <a href="{{ route($m['route']) }}"
                               class="group relative flex items-center gap-2.5 rounded-md px-2.5 py-2 text-[13px] font-semibold
                                      transition-colors duration-150
                                      {{ $active
                                            ? 'bg-white/[0.10] text-white'
                                            : 'text-[#a3bfb0] hover:bg-white/[0.05] hover:text-white' }}">

                                @if($active)
                                    <span class="absolute left-0 top-1/2 h-4 w-[2px] -translate-y-1/2 rounded-r bg-emerald-300"></span>
                                @endif

                                <svg class="h-[17px] w-[17px] shrink-0 transition-colors
                                            {{ $active ? 'text-emerald-300' : 'text-[#7f9d8d] group-hover:text-[#a3bfb0]' }}"
                                     fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $m['icon'] }}"/>
                                </svg>

                                <span class="truncate">{{ $m['label'] }}</span>

                                @if($m['badge'])
                                    <span class="ml-auto rounded-full px-1.5 py-[1px] text-[10px] font-bold tabular-nums
                                                 {{ $badgeTone[$m['tone']] ?? $badgeTone['neutral'] }}">
                                        {{ $m['badge'] > 99 ? '99+' : $m['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>

        {{-- User card --}}
        <div class="shrink-0 border-t border-white/[0.09] p-2.5">
            <div class="flex items-center gap-2.5 rounded-md px-2 py-2">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full
                            border border-emerald-300/25 bg-emerald-300/10 text-[12px] font-bold text-white">
                    @if(auth()->check() && (auth()->user()->profile_photo || auth()->user()->avatar))
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ $userName }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(mb_substr($userName, 0, 1)) }}
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-bold leading-tight text-white">{{ $userName }}</p>
                    <p class="truncate text-[11px] capitalize leading-tight text-[#8fae9e]">{{ $userRole }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-0.5">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-2 rounded-md px-2.5 py-2 text-[13px] font-semibold
                               text-[#a3bfb0] transition-colors hover:bg-red-500/15 hover:text-red-200">
                    <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm lg:hidden"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"></div>

    {{-- MAIN --}}
    <div class="flex min-h-screen min-w-0 flex-col lg:ml-[256px]">

        <header class="sticky top-0 z-20 flex h-14 items-center gap-2.5
                       border-b border-line bg-white/95 px-3.5 backdrop-blur-sm sm:gap-3 sm:px-5 lg:px-7">

            <button @click="sidebarOpen = true"
                    class="-ml-1 shrink-0 rounded-md p-2 text-muted transition
                           hover:bg-slate-100 hover:text-ink lg:hidden"
                    aria-label="Buka menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Mobile: Brand SILAGO + judul halaman selalu tampil --}}
            <div class="flex min-w-0 items-center gap-1.5 text-[13px] font-semibold lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 font-extrabold tracking-[-0.4px] text-brand-800">SILAGO</a>
                <span class="text-slate-300">/</span>
                <span class="truncate text-ink">@yield('title', 'Dashboard')</span>
            </div>

            {{-- Desktop breadcrumb --}}
            <p class="hidden min-w-0 items-center text-[12px] font-semibold text-faint lg:flex">
                <span>SILAGO</span>
                <span class="mx-1.5 text-slate-300">/</span>
                <span class="truncate text-ink">@yield('title', 'Dashboard')</span>
            </p>

            <div class="ml-auto flex shrink-0 items-center gap-1 sm:gap-2">

                <div x-data="{ notifOpen: false }" @click.outside="notifOpen = false" @keydown.escape.window="notifOpen = false" class="relative">
                    <button @click="notifOpen = !notifOpen"
                            class="relative rounded-md p-2 text-muted transition-colors
                                   hover:bg-slate-100 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40"
                            aria-label="Notifikasi">
                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($totalPendingNotif > 0)
                            <span class="absolute right-1 top-1 flex h-[15px] min-w-[15px] items-center justify-center
                                         rounded-full bg-brand-700 px-1 text-[9px] font-bold text-white ring-2 ring-white">
                                {{ $totalPendingNotif > 9 ? '9+' : $totalPendingNotif }}
                            </span>
                        @endif
                    </button>

                    <div x-show="notifOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="fixed inset-x-3 top-[60px] z-50 overflow-hidden rounded-xl border border-line bg-white shadow-lift
                                sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80">

                        <div class="flex items-center justify-between border-b border-line px-4 py-3">
                            <h3 class="text-[13px] font-bold text-ink">Notifikasi</h3>
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-muted">
                                {{ $totalPendingNotif }} perlu tindakan
                            </span>
                        </div>

                        <div class="max-h-80 divide-y divide-line overflow-y-auto">
                            @if($pendingVerificationCount > 0)
                                <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}"
                                   class="flex items-start gap-3 p-3.5 transition-colors hover:bg-slate-50">
                                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[12px] font-semibold text-ink">Verifikasi barang baru</p>
                                        <p class="mt-0.5 text-[11px] text-muted">
                                            <strong class="font-bold text-ink">{{ $pendingVerificationCount }}</strong> barang menunggu peninjauan.
                                        </p>
                                    </div>
                                </a>
                            @endif

                            @if($pendingReportsCount > 0)
                                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                                   class="flex items-start gap-3 p-3.5 transition-colors hover:bg-slate-50">
                                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-ink">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[12px] font-semibold text-ink">Laporan pelanggaran</p>
                                        <p class="mt-0.5 text-[11px] text-muted">
                                            <strong class="font-bold text-ink">{{ $pendingReportsCount }}</strong> laporan perlu ditindaklanjuti.
                                        </p>
                                    </div>
                                </a>
                            @endif

                            @if($totalPendingNotif === 0)
                                <div class="px-4 py-7 text-center">
                                    <p class="text-[11px] text-faint">Tidak ada notifikasi baru.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="hidden h-5 w-px bg-line sm:block"></div>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2 rounded-md px-1 py-1 transition hover:bg-slate-100">
                    <span class="hidden text-[12px] font-semibold text-muted sm:inline">{{ $userName }}</span>
                    <div class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full
                                border border-line bg-brand-50 text-[10px] font-bold text-brand-700">
                        @if(auth()->check() && (auth()->user()->profile_photo || auth()->user()->avatar))
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ $userName }}" class="h-full w-full object-cover">
                        @else
                            {{ strtoupper(mb_substr($userName, 0, 1)) }}
                        @endif
                    </div>
                </a>
            </div>
        </header>

        {{-- Toast --}}
        <div class="pointer-events-none fixed inset-x-3 top-16 z-50 space-y-2 sm:inset-x-auto sm:right-6 sm:top-5 sm:w-full sm:max-w-sm">
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="translate-y-2 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="pointer-events-auto flex w-full max-w-sm items-start gap-2.5 rounded-lg
                            border border-line bg-white p-3.5 shadow-lift" role="alert">
                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-emerald-50 text-emerald-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[12px] font-bold text-ink">Berhasil</p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-muted">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="shrink-0 rounded p-1 text-faint transition hover:bg-slate-100">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="translate-y-2 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="pointer-events-auto flex w-full max-w-sm items-start gap-2.5 rounded-lg
                            border border-line bg-white p-3.5 shadow-lift" role="alert">
                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-red-50 text-red-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[12px] font-bold text-ink">Perhatian</p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-muted">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" class="shrink-0 rounded p-1 text-faint transition hover:bg-slate-100">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        <main class="min-w-0 flex-1 px-3.5 py-4 sm:px-5 sm:py-5 lg:px-7 lg:py-6">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
