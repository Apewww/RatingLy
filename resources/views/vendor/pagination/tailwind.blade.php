@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-3">
        {{-- Mobile Prev / Next --}}
        <div class="flex flex-1 items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-8 items-center rounded-md border border-[#E4E4E7] bg-[#FAFAFA] px-3 text-xs font-medium text-[#A1A1AA] cursor-default">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex h-8 items-center rounded-md border border-[#E4E4E7] bg-white px-3 text-xs font-medium text-[#09090B] hover:bg-[#F4F4F5] transition-colors">
                    Sebelumnya
                </a>
            @endif

            <span class="font-mono-tabular text-xs text-[#71717A]">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex h-8 items-center rounded-md border border-[#E4E4E7] bg-white px-3 text-xs font-medium text-[#09090B] hover:bg-[#F4F4F5] transition-colors">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex h-8 items-center rounded-md border border-[#E4E4E7] bg-[#FAFAFA] px-3 text-xs font-medium text-[#A1A1AA] cursor-default">
                    Berikutnya
                </span>
            @endif
        </div>

        {{-- Desktop Summary & Editorial Page Buttons --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
            <p class="text-xs text-[#71717A]">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-mono-tabular font-medium text-[#09090B]">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-mono-tabular font-medium text-[#09090B]">{{ $paginator->lastItem() }}</span>
                @else
                    <span class="font-mono-tabular font-medium text-[#09090B]">{{ $paginator->count() }}</span>
                @endif
                dari
                <span class="font-mono-tabular font-medium text-[#09090B]">{{ $paginator->total() }}</span>
                hasil
            </p>

            <div class="inline-flex items-center -space-x-px rounded-md shadow-xs" role="group">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya"
                          class="inline-flex h-8 w-8 items-center justify-center rounded-l-md border border-[#E4E4E7] bg-[#FAFAFA] text-[#A1A1AA] cursor-default">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                       class="inline-flex h-8 w-8 items-center justify-center rounded-l-md border border-[#E4E4E7] bg-white text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true"
                              class="inline-flex h-8 items-center border border-[#E4E4E7] bg-white px-2.5 font-mono-tabular text-xs text-[#71717A] cursor-default">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="relative z-10 inline-flex h-8 min-w-[2rem] items-center justify-center border border-[#18181B] bg-[#18181B] px-2.5 font-mono-tabular text-xs font-semibold text-white cursor-default">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}"
                                   class="inline-flex h-8 min-w-[2rem] items-center justify-center border border-[#E4E4E7] bg-white px-2.5 font-mono-tabular text-xs font-medium text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                       class="inline-flex h-8 w-8 items-center justify-center rounded-r-md border border-[#E4E4E7] bg-white text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#09090B] transition-colors">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya"
                          class="inline-flex h-8 w-8 items-center justify-center rounded-r-md border border-[#E4E4E7] bg-[#FAFAFA] text-[#A1A1AA] cursor-default">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
