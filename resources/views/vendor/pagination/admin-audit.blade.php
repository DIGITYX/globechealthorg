@if ($paginator->hasPages())
    <nav>
        <ul class="pagination justify-content-center mb-0" style="gap: 4px;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link fze main-font" style="background-color:#ffcbc8 !important; color:{{ brand('primary', '#7a0202') }} !important; border:1px solid #e0a8a5 !important; border-radius:6px; padding:6px 14px;">&laquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link fze main-font" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="background-color:#ffcbc8 !important; color:{{ brand('primary', '#7a0202') }} !important; border:1px solid #e0a8a5 !important; border-radius:6px; padding:6px 14px; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.backgroundColor='#f0b0ad'" onmouseout="this.style.backgroundColor='#ffcbc8'">&laquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link fze main-font" style="background-color:#ffcbc8 !important; color:{{ brand('primary', '#7a0202') }} !important; border:1px solid #e0a8a5 !important; border-radius:6px; padding:6px 14px;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link fze main-font" style="background-color:{{ brand('primary', '#7a0202') }} !important; color:#ffffff !important; border:1px solid {{ brand('primary', '#7a0202') }} !important; border-radius:6px; padding:6px 14px; font-weight:700; box-shadow:0 0 0 2px rgba({{ brand_rgb('primary', '122,2,2') }},0.25);">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link fze main-font" href="{{ $url }}" style="background-color:#ffcbc8 !important; color:{{ brand('primary', '#7a0202') }} !important; border:1px solid #e0a8a5 !important; border-radius:6px; padding:6px 14px; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.backgroundColor='#f0b0ad'" onmouseout="this.style.backgroundColor='#ffcbc8'">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link fze main-font" href="{{ $paginator->nextPageUrl() }}" rel="next" style="background-color:#ffcbc8 !important; color:{{ brand('primary', '#7a0202') }} !important; border:1px solid #e0a8a5 !important; border-radius:6px; padding:6px 14px; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.backgroundColor='#f0b0ad'" onmouseout="this.style.backgroundColor='#ffcbc8'">&raquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link fze main-font" style="background-color:#ffcbc8 !important; color:{{ brand('primary', '#7a0202') }} !important; border:1px solid #e0a8a5 !important; border-radius:6px; padding:6px 14px;">&raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
