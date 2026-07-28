@if ($paginator->hasPages())
<nav aria-label="Page navigation" style="display:flex;flex-direction:column;align-items:center;gap:8px;margin-top:24px;">
    {{-- Results summary --}}
    <p style="font-size:0.82rem;color:#6b7280;margin:0;">
        Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong> bookings
    </p>

    {{-- Page links --}}
    <ul style="display:flex;align-items:center;gap:4px;list-style:none;margin:0;padding:0;">

        {{-- Previous Button --}}
        @if ($paginator->onFirstPage())
            <li>
                <span style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:#f3f4f6;color:#d1d5db;cursor:not-allowed;font-size:1rem;border:1px solid #e5e7eb;" aria-disabled="true">
                    &#8249;
                </span>
            </li>
        @else
            <li>
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"
                    style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:#fff;color:#374151;font-size:1rem;border:1px solid #e5e7eb;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#fff7ed';this.style.borderColor='#ff6b35';this.style.color='#ff6b35';"
                    onmouseout="this.style.background='#fff';this.style.borderColor='#e5e7eb';this.style.color='#374151';">
                    &#8249;
                </a>
            </li>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li>
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;color:#9ca3af;font-size:0.85rem;">
                        &hellip;
                    </span>
                </li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li>
                            <span aria-current="page"
                                style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#FF6B35,#F7931E);color:#fff;font-size:0.85rem;font-weight:700;border:none;box-shadow:0 4px 12px rgba(255,107,53,0.35);">
                                {{ $page }}
                            </span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $url }}"
                                style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:#fff;color:#374151;font-size:0.85rem;font-weight:500;border:1px solid #e5e7eb;text-decoration:none;transition:all 0.2s;"
                                onmouseover="this.style.background='#fff7ed';this.style.borderColor='#ff6b35';this.style.color='#ff6b35';"
                                onmouseout="this.style.background='#fff';this.style.borderColor='#e5e7eb';this.style.color='#374151';">
                                {{ $page }}
                            </a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Button --}}
        @if ($paginator->hasMorePages())
            <li>
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"
                    style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:#fff;color:#374151;font-size:1rem;border:1px solid #e5e7eb;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#fff7ed';this.style.borderColor='#ff6b35';this.style.color='#ff6b35';"
                    onmouseout="this.style.background='#fff';this.style.borderColor='#e5e7eb';this.style.color='#374151';">
                    &#8250;
                </a>
            </li>
        @else
            <li>
                <span style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:#f3f4f6;color:#d1d5db;cursor:not-allowed;font-size:1rem;border:1px solid #e5e7eb;" aria-disabled="true">
                    &#8250;
                </span>
            </li>
        @endif

    </ul>
</nav>
@endif
