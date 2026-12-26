@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-sm text-gray-600">
            Showing
            {{-- <span class="font-semibold tabular-nums text-gray-900">{{ $paginator->firstItem() ?? 0 }}</span> --}}
            {{-- <span class="px-0.5 text-gray-400">–</span> --}}
            <span class="font-semibold tabular-nums text-gray-900">{{ $paginator->lastItem() ?? 0 }}</span>
            of
            <span class="font-semibold tabular-nums text-gray-900">{{ number_format($paginator->total()) }}</span>
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="inline-flex min-h-9 cursor-not-allowed items-center gap-1 rounded-lg border border-gray-200 bg-gray-100 px-3 text-sm font-medium text-gray-400">
                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    <span class="hidden sm:inline">Previous</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" data-ajax-pagination-link aria-label="{{ __('pagination.previous') }}" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-rose-200 bg-white px-3 text-sm font-medium text-red-900 shadow-sm transition hover:border-red-300 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    <span class="hidden sm:inline">Previous</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex min-h-9 min-w-9 items-center justify-center px-1 text-sm font-medium text-gray-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border border-red-800 bg-red-800 px-2 text-sm font-semibold text-white shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" data-ajax-pagination-link aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border border-gray-200 bg-white px-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-rose-300 hover:bg-rose-50 hover:text-red-900 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" data-ajax-pagination-link aria-label="{{ __('pagination.next') }}" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-rose-200 bg-white px-3 text-sm font-medium text-red-900 shadow-sm transition hover:border-red-300 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                    <span class="hidden sm:inline">Next</span>
                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="inline-flex min-h-9 cursor-not-allowed items-center gap-1 rounded-lg border border-gray-200 bg-gray-100 px-3 text-sm font-medium text-gray-400">
                    <span class="hidden sm:inline">Next</span>
                    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
