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
                            50:  '#ebf4ee',
                            100: '#d7e9dd',
                            200: '#b0d3bd',
                            500: '#1a7a3f',
                            600: '#186b37',
                            700: '#166534',
                            800: '#14532d',
                            900: '#0f3d22',
                        },
                        ink:   '#0f172a',
                        muted: '#64748b',
                        faint: '#94a3b8',
                        line:  '#e2e8f0',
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
        .bg-grid {
            background-image:
                linear-gradient(90deg, rgba(22,101,52,0.03) 1px, transparent 1px),
                linear-gradient(180deg, rgba(22,101,52,0.03) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .nav-scroll::-webkit-scrollbar{width:6px;}
        .nav-scroll::-webkit-scrollbar-track{background:transparent;}
        .nav-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.16);border-radius:999px;}
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('styles')
</head>

@php
    $pendingReportsCount = \App\Models\Report::where('status', 'pending')->count();
    $pendingVerificationCount = \App\Models\Product::where('verification_status', 'pending')->count();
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
        'amber'   => 'bg-amber-400/90 text-amber-950',
        'red'     => 'bg-red-400/90 text-red-950',
        'neutral' => 'bg-white/20 text-white',
    ];
@endphp

<body class="bg-page font-sans text-ink antialiased">
<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="relative min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-30 flex w-[260px] flex-col
                  bg-[linear-gradient(180deg,#166534_0%,#14532d_100%)] text-white
                  shadow-[4px_0_24px_rgba(15,61,34,0.18)]
                  transition-transform duration-300 ease-in-out"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        <div class="flex h-16 shrink-0 items-center gap-2.5 border-b border-white/10 px-6">
            <span class="text-[22px] font-extrabold leading-none tracking-[-0.6px]">SILAGO</span>
            <span class="rounded-full border border-white/20 bg-white/10 px-[9px] py-[3px]
                         text-[10px] font-bold uppercase leading-[15px] tracking-[0.55px] text-emerald-100">
                {{ $userRole }}
            </span>
            <button @click="sidebarOpen = false"
                    class="ml-auto rounded-md p-1.5 text-emerald-200/70 transition hover:bg-white/10 hover:text-white lg:hidden"
                    aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="nav-scroll flex-1 overflow-y-auto px-3 py-3">
            @foreach($menuGroups as $group)
                @if(!empty($group['items']))
                    <p class="px-3 pb-2 pt-4 text-[10px] font-bold uppercase tracking-[0.9px] text-emerald-200/50 first:pt-1">
                        {{ $group['label'] }}
                    </p>

                    <div class="space-y-0.5">
                        @foreach($group['items'] as $m)
                            @php $active = request()->routeIs($m['active']); @endphp
                            <a href="{{ route($m['route']) }}"
                               class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold
                                      transition-colors duration-150
                                      {{ $active
                                            ? 'bg-white/[0.14] text-white'
                                            : 'text-emerald-100/70 hover:bg-white/[0.07] hover:text-white' }}">

                                @if($active)
                                    <span class="absolute left-0 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-r-full bg-emerald-300"></span>
                                @endif

                                <svg class="h-[18px] w-[18px] shrink-0 transition-colors
                                            {{ $active ? 'text-emerald-200' : 'text-emerald-200/50 group-hover:text-emerald-200/80' }}"
                                     fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $m['icon'] }}"/>
                                </svg>

                                <span class="truncate">{{ $m['label'] }}</span>

                                @if($m['badge'])
                                    <span class="ml-auto rounded-full px-2 py-[1px] text-[11px] font-bold tabular-nums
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

        <div class="shrink-0 border-t border-white/10 p-3">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full
                            border border-white/20 bg-white/15 text-sm font-bold text-white">
                    @if(auth()->check() && (auth()->user()->profile_photo || auth()->user()->avatar))
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ $userName }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(mb_substr($userName, 0, 1)) }}
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold leading-tight text-white">{{ $userName }}</p>
                    <p class="truncate text-[11px] capitalize leading-tight text-emerald-200/60">{{ $userRole }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-1">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-semibold
                               text-emerald-100/70 transition-colors hover:bg-red-500/15 hover:text-red-200">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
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
    <div class="flex min-h-screen flex-col lg:ml-[260px]">

        <header class="sticky top-0 z-10 flex h-16 items-center gap-3
                       border-b border-line bg-white/95 px-4 backdrop-blur-sm lg:px-8">

            <button @click="sidebarOpen = true"
                    class="-ml-1.5 shrink-0 rounded-lg p-2 text-muted transition
                           hover:bg-slate-100 hover:text-ink lg:hidden"
                    aria-label="Buka menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <p class="hidden text-[11px] font-bold uppercase tracking-[0.7px] text-faint sm:block">
                SILAGO
                <span class="mx-1.5 text-line">/</span>
                <span class="text-muted">@yield('title', 'Dashboard')</span>
            </p>

            <div class="ml-auto flex items-center gap-1.5">

                <div x-data="{ notifOpen: false }" @click.outside="notifOpen = false" class="relative">
                    <button @click="notifOpen = !notifOpen"
                            class="relative rounded-lg p-2 text-muted transition-colors
                                   hover:bg-slate-100 hover:text-ink"
                            aria-label="Notifikasi">
                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($totalPendingNotif > 0)
                            <span class="absolute right-1 top-1 flex h-4 min-w-[16px] items-center justify-center
                                         rounded-full bg-red-600 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                {{ $totalPendingNotif > 9 ? '9+' : $totalPendingNotif }}
                            </span>
                        @endif
                    </button>

                    <div x-show="notifOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute right-0 z-50 mt-2 w-[340px] overflow-hidden rounded-xl
                                border border-line bg-white shadow-lift">

                        <div class="flex items-center justify-between border-b border-line bg-slate-50/80 px-4 py-3">
                            <h3 class="text-[13px] font-bold text-ink">Notifikasi Admin</h3>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.5px]
                                         {{ $totalPendingNotif > 0 ? 'bg-red-50 text-red-700' : 'bg-slate-100 text-muted' }}">
                                {{ $totalPendingNotif }} perlu tindakan
                            </span>
                        </div>

                        <div class="max-h-80 divide-y divide-line overflow-y-auto">
                            @if($pendingVerificationCount > 0)
                                <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}"
                                   class="flex items-start gap-3 p-3.5 transition-colors hover:bg-brand-50">
                                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[13px] font-semibold text-ink">Verifikasi Barang Baru</p>
                                        <p class="mt-0.5 text-xs text-muted">
                                            <strong class="font-bold text-amber-600">{{ $pendingVerificationCount }}</strong> barang menunggu verifikasi.
                                        </p>
                                    </div>
                                </a>
                            @endif

                            @if($pendingReportsCount > 0)
                                <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}"
                                   class="flex items-start gap-3 p-3.5 transition-colors hover:bg-red-50/60">
                                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[13px] font-semibold text-ink">Laporan Pelanggaran</p>
                                        <p class="mt-0.5 text-xs text-muted">
                                            <strong class="font-bold text-red-600">{{ $pendingReportsCount }}</strong> laporan perlu ditindaklanjuti.
                                        </p>
                                    </div>
                                </a>
                            @endif

                            @if($totalPendingNotif === 0)
                                <div class="px-4 py-8 text-center">
                                    <svg class="mx-auto mb-2 h-8 w-8 text-faint" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-xs text-muted">Tidak ada notifikasi baru saat ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mx-1 h-6 w-px bg-line"></div>

                <div class="hidden items-center gap-2.5 sm:flex">
                    <span class="text-[13px] font-semibold text-muted">{{ $userName }}</span>
                    <div class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full
                                border border-line bg-brand-50 text-[11px] font-bold text-brand-700">
                        @if(auth()->check() && (auth()->user()->profile_photo || auth()->user()->avatar))
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ $userName }}" class="h-full w-full object-cover">
                        @else
                            {{ strtoupper(mb_substr($userName, 0, 1)) }}
                        @endif
                    </div>
                </div>
            </div>
        </header>

        {{-- Toast --}}
        <div class="pointer-events-none fixed right-4 top-4 z-50 space-y-3 sm:right-6 sm:top-6">
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl
                            border border-emerald-200 bg-white p-4 shadow-lift" role="alert">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13px] font-bold text-ink">Berhasil</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="shrink-0 rounded-md p-1 text-faint transition hover:bg-slate-100 hover:text-muted">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl
                            border border-red-200 bg-white p-4 shadow-lift" role="alert">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13px] font-bold text-ink">Perhatian</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" class="shrink-0 rounded-md p-1 text-faint transition hover:bg-slate-100 hover:text-muted">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        <main class="relative flex-1">
            <div class="bg-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative px-4 py-5 lg:px-8 lg:py-7">
                @yield('content')
            </div>
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
