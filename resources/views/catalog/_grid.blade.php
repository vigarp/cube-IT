@if ($merchandises->isEmpty())
    <div class="admin-card p-5 text-center my-4">
        <i class="bi bi-search fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h3 class="h5 mb-2">Merchandise tidak ditemukan</h3>
        <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih Event Track lainnya.</p>
        <button type="button" class="btn btn-gdg-outline btn-sm js-clear-filters">Tampilkan Semua Item</button>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mt-1">
        @foreach ($merchandises as $item)
            <div class="col">
                <article class="gdg-product-card position-relative">
                    <div class="gdg-product-thumb">
                        <img src="{{ asset(ltrim($item->gambar, '/')) }}" alt="{{ $item->nama_barang }}">
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="gdg-track-dot" style="background-color: {{ $item->track_accent }};"></span>
                            <span class="gdg-product-track text-truncate">{{ $item->event_terkait }}</span>
                        </div>
                        @php
                            $itemDesc = $item->deskripsi
                                ?: 'Merchandise resmi edisi CUBE-IT 2026 Fakultas Ilmu Komputer.';
                        @endphp
                        <h3 class="gdg-product-title mb-2">
                            <button
                                type="button"
                                class="btn btn-link p-0 text-start text-decoration-none stretched-link js-view-detail"
                                style="color: inherit; font-weight: inherit; font-size: inherit; line-height: inherit;"
                                data-bs-toggle="modal"
                                data-bs-target="#merchDetailModal"
                                data-id-barang="{{ $item->id_barang }}"
                                data-nama="{{ $item->nama_barang }}"
                                data-kategori="{{ $item->kategori }}"
                                data-track="{{ $item->event_terkait }}"
                                data-harga="{{ $item->formatted_price }}"
                                data-stok="{{ $item->stok }}"
                                data-status="{{ $item->stock_status }}"
                                data-badge-class="{{ $item->stock_badge_class }}"
                                data-deskripsi="{{ $itemDesc }}"
                                data-gambar="{{ asset(ltrim($item->gambar, '/')) }}"
                            >
                                {{ $item->nama_barang }}
                            </button>
                        </h3>
                        <div class="small text-muted mb-3">
                            <span>{{ $item->id_barang }}</span> &middot; <span>{{ $item->kategori }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="gdg-product-price">{{ $item->formatted_price }}</span>
                            <span class="badge-stock {{ $item->stock_badge_class }}">{{ $item->stock_status }}</span>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    {{-- Pagination & Per-Page Bar --}}
    <div
        class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top"
        style="border-color: var(--cube-border) !important;"
    >
        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
            <label for="catalogPerPage" class="mb-0">Tampilkan</label>
            <select id="catalogPerPage" class="form-select form-select-sm gdg-filter-select w-auto js-per-page">
                @foreach ($perPageOptions as $option)
                    <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                @endforeach
            </select>
            <span>
                per halaman &middot;
                {{ $merchandises->firstItem() }}–{{ $merchandises->lastItem() }}
                dari {{ $merchandises->total() }} item
            </span>
        </div>

        @if ($merchandises->hasPages())
            <nav aria-label="Navigasi halaman katalog" class="js-catalog-pagination">
                {{ $merchandises->onEachSide(1)->links() }}
            </nav>
        @endif
    </div>
@endif
