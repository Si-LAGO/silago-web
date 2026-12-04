@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="hidden text-xs text-muted sm:block">
            Menampilkan <span class="font-semibold text-ink">{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}</span>
            dari <span class="font-semibold text-ink">{{ $paginator->total() }}</span> data
        </p>

        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-line bg-slate-50 px-3 text-sm font-medium text-faint">
                    <span aria-hidden="true">←</span> Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-line bg-white px-3 text-sm font-semibold text-ink transition hover:border-brand-200 hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-brand-200">
                    <span aria-hidden="true">←</span> Sebelumnya
                </a>
            @endif

            <span class="text-xs font-medium tabular-nums text-muted">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-line bg-white px-3 text-sm font-semibold text-ink transition hover:border-brand-200 hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-brand-200">
                    Berikutnya <span aria-hidden="true">→</span>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-line bg-slate-50 px-3 text-sm font-medium text-faint">
                    Berikutnya <span aria-hidden="true">→</span>
                </span>
            @endif
        </div>

        <div class="hidden items-center gap-1 sm:flex">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-slate-50 text-faint">←</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-white text-ink transition hover:border-brand-200 hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-brand-200">←</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex h-9 min-w-9 items-center justify-center px-2 text-sm text-faint">{{ $element }}</span>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-brand px-2.5 text-sm font-semibold text-white shadow-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-transparent px-2.5 text-sm font-medium text-muted transition hover:border-line hover:bg-slate-50 hover:text-ink focus:outline-none focus:ring-2 focus:ring-brand-200">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-white text-ink transition hover:border-brand-200 hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-brand-200">→</a>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-slate-50 text-faint">→</span>
            @endif
        </div>
    </nav>
@endif
