@props(['paginator', 'label' => 'data', 'variant' => 'table'])

@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $startPage = max(1, $currentPage - 1);
        $endPage = min($lastPage, $currentPage + 1);

        if ($currentPage <= 2) {
            $endPage = min($lastPage, 3);
        }
        if ($currentPage >= $lastPage - 1) {
            $startPage = max(1, $lastPage - 2);
        }

        $wrapperClass = $variant === 'card'
            ? 'mt-8 bg-white rounded-2xl shadow-sm border border-g100 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3'
            : 'px-6 py-4 border-t border-g100 flex flex-wrap items-center justify-between gap-3';
    @endphp
    <div {{ $attributes->merge(['class' => $wrapperClass]) }}>
        <span class="text-[12px] font-medium text-g500">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $label }}
        </span>
        <div class="inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="w-8 h-8 rounded-lg border border-g200 text-g300 flex items-center justify-center text-xs"><i class="fi fi-rr-angle-small-left"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-g200 text-g700 hover:border-primary hover:text-primary flex items-center justify-center text-xs transition-colors"><i class="fi fi-rr-angle-small-left"></i></a>
            @endif

            @if ($startPage > 1)
                <a href="{{ $paginator->url(1) }}" class="w-8 h-8 rounded-lg border border-g200 text-g700 font-semibold hover:border-primary hover:text-primary flex items-center justify-center text-xs transition-colors">1</a>
                @if ($startPage > 2)
                    <span class="px-1 text-xs font-semibold text-g400">...</span>
                @endif
            @endif

            @foreach (range($startPage, $endPage) as $page)
                @if ($page === $currentPage)
                    <span class="w-8 h-8 rounded-lg bg-primary text-white font-bold flex items-center justify-center text-xs">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="w-8 h-8 rounded-lg border border-g200 text-g700 font-semibold hover:border-primary hover:text-primary flex items-center justify-center text-xs transition-colors">{{ $page }}</a>
                @endif
            @endforeach

            @if ($endPage < $lastPage)
                @if ($endPage < $lastPage - 1)
                    <span class="px-1 text-xs font-semibold text-g400">...</span>
                @endif
                <a href="{{ $paginator->url($lastPage) }}" class="w-8 h-8 rounded-lg border border-g200 text-g700 font-semibold hover:border-primary hover:text-primary flex items-center justify-center text-xs transition-colors">{{ $lastPage }}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-g200 text-g700 hover:border-primary hover:text-primary flex items-center justify-center text-xs transition-colors"><i class="fi fi-rr-angle-small-right"></i></a>
            @else
                <span class="w-8 h-8 rounded-lg border border-g200 text-g300 flex items-center justify-center text-xs"><i class="fi fi-rr-angle-small-right"></i></span>
            @endif
        </div>
    </div>
@endif
