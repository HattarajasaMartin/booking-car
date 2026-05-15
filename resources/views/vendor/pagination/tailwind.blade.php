@if ($paginator->hasPages())
<nav class="flex items-center gap-1">

    {{-- Prev --}}
    @if ($paginator->onFirstPage())
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-800 bg-gray-900 text-gray-600 cursor-not-allowed text-sm">‹</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-700 bg-gray-800 text-gray-400 hover:border-yellow-400 hover:text-yellow-400 transition text-sm">‹</a>
    @endif

    {{-- Nomor halaman --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-800 bg-gray-900 text-gray-600 text-sm">...</span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-yellow-400 bg-yellow-400 text-gray-950 font-bold text-sm">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-700 bg-gray-800 text-gray-400 hover:border-yellow-400 hover:text-yellow-400 transition text-sm">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-700 bg-gray-800 text-gray-400 hover:border-yellow-400 hover:text-yellow-400 transition text-sm">›</a>
    @else
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-800 bg-gray-900 text-gray-600 cursor-not-allowed text-sm">›</span>
    @endif

</nav>
@endif