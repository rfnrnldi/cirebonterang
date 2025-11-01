{{-- resources/views/custom/pagination.blade.php --}}
@if ($paginator->hasPages())
    <div class="pagination-wrapper {{ $theme ?? '' }}">
        <div class="row align-items-center">
            <div class="col-md-6 col-12">
                <div class="pagination-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Menampilkan <strong>{{ $paginator->firstItem() }}</strong> sampai
                    <strong>{{ $paginator->lastItem() }}</strong>
                    dari <strong>{{ $paginator->total() }}</strong> {{ $itemName ?? 'data' }}
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="pagination-controls">
                    <nav aria-label="Pagination Navigation">
                        <ul class="pagination">
                            {{-- Previous Page Link --}}
                            @if ($paginator->onFirstPage())
                                <li class="page-item disabled" aria-disabled="true">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-left me-1"></i>
                                        <span class="d-none d-sm-inline">Sebelumnya</span>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                                        <i class="fas fa-chevron-left me-1"></i>
                                        <span class="d-none d-sm-inline">Sebelumnya</span>
                                    </a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @foreach ($elements as $element)
                                {{-- "Three Dots" Separator --}}
                                @if (is_string($element))
                                    <li class="page-item disabled" aria-disabled="true">
                                        <span class="page-link" aria-label="...">{{ $element }}</span>
                                    </li>
                                @endif

                                {{-- Array Of Links --}}
                                @if (is_array($element))
                                    @foreach ($element as $page => $url)
                                        @if ($page == $paginator->currentPage())
                                            <li class="page-item active" aria-current="page">
                                                <span class="page-link"
                                                    aria-label="Page {{ $page }}">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}"
                                                    aria-label="Page {{ $page }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach

                            {{-- Next Page Link --}}
                            @if ($paginator->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                                        <span class="d-none d-sm-inline">Selanjutnya</span>
                                        <i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled" aria-disabled="true">
                                    <span class="page-link">
                                        <span class="d-none d-sm-inline">Selanjutnya</span>
                                        <i class="fas fa-chevron-right ms-1"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        {{-- Optional: Quick Page Jump --}}
        @if ($paginator->lastPage() > 10)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-center align-items-center gap-3">
                        <span class="text-muted small">Langsung ke halaman:</span>
                        <div class="pagination-jump">
                            <input type="number" class="form-control form-control-sm"
                                style="width: 80px; display: inline-block;" min="1"
                                max="{{ $paginator->lastPage() }}" value="{{ $paginator->currentPage() }}"
                                onchange="jumpToPage(this.value)" placeholder="No">
                            <span class="text-muted small ms-2">dari {{ $paginator->lastPage() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        function jumpToPage(page) {
            if (page >= 1 && page <= {{ $paginator->lastPage() }}) {
                const url = new URL(window.location);
                url.searchParams.set('page', page);
                window.location.href = url.toString();
            }
        }
    </script>
@endif
