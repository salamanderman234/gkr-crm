@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="text-sm text-slate-500">
            Menampilkan <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span> data
        </div>

        <ul class="inline-flex items-center -space-x-px text-sm shadow-xs">
            {{-- Previous Page Link --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center px-3 py-1.5 border border-slate-300 rounded-l bg-slate-50 text-slate-400 cursor-not-allowed select-none" aria-disabled="true">
                        &laquo;
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                       class="inline-flex items-center justify-center px-3 py-1.5 border border-slate-300 rounded-l bg-white text-emerald-800 hover:bg-slate-100 transition">
                        &laquo;
                    </a>
                @endif
            </li>

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="inline-flex items-center justify-center px-3 py-1.5 border border-slate-300 bg-white text-slate-400">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="relative z-10 inline-flex items-center justify-center px-3.5 py-1.5 border border-emerald-800 bg-emerald-800 text-white font-semibold">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex items-center justify-center px-3.5 py-1.5 border border-slate-300 bg-white text-emerald-800 hover:bg-slate-100 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                       class="inline-flex items-center justify-center px-3 py-1.5 border border-slate-300 rounded-r bg-white text-emerald-800 hover:bg-slate-100 transition">
                        &raquo;
                    </a>
                @else
                    <span class="inline-flex items-center justify-center px-3 py-1.5 border border-slate-300 rounded-r bg-slate-50 text-slate-400 cursor-not-allowed select-none" aria-disabled="true">
                        &raquo;
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
