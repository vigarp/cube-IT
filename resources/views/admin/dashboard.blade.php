@extends('admin.template')

@section('title', 'Dashboard Admin — CUBE-IT 2026')
@section('page-title', 'Dashboard Inventaris Merchandise')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-3 h-100">
                <div class="small text-muted mb-1">Total Jenis Merchandise</div>
                <div class="fs-3 fw-bold" style="color: var(--cube-blue-primary);">{{ $stats['total_items'] }}</div>
                <div class="small text-muted">Item terdaftar di katalog</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-3 h-100">
                <div class="small text-muted mb-1">Total Stok Tersedia</div>
                <div class="fs-3 fw-bold" style="color: var(--cube-green-badge);">{{ $stats['total_stock'] }}</div>
                <div class="small text-muted">Unit siap jual di booth</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-3 h-100">
                <div class="small text-muted mb-1">Stok Menipis / Sold Out</div>
                <div class="fs-3 fw-bold" style="color: var(--cube-red-badge);">
                    {{ $stats['low_stock_count'] }} / {{ $stats['sold_out_count'] }}
                </div>
                <div class="small text-muted">Perlu perhatian restock</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-3 h-100">
                <div class="small text-muted mb-1">Estimasi Nilai Stok</div>
                <div class="fs-4 fw-bold text-dark">
                    Rp {{ number_format($stats['inventory_value'], 0, ',', '.') }}
                </div>
                <div class="small text-muted">Akumulasi harga &times; stok</div>
            </div>
        </div>
    </div>

    <div class="admin-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-semibold mb-0">Daftar Merchandise Terbaru</h2>
                <p class="small text-muted mb-0">Ringkasan inventaris merchandise yang terdaftar di sistem.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.merchandises.create') }}" class="btn btn-gdg-primary btn-sm">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Data
                </a>
                <a
                    href="{{ route('admin.merchandises.pdf') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-gdg-outline btn-sm"
                >
                    <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Export PDF
                </a>
                <a href="{{ route('admin.merchandises.index') }}" class="btn btn-gdg-outline btn-sm">
                    Kelola Semua
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle admin-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID Barang</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Event Terkait</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentMerchandises as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->id_barang }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td class="small text-muted">{{ $item->event_terkait }}</td>
                            <td>{{ $item->formatted_price }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                <span class="badge-stock {{ $item->stock_badge_class }}">
                                    {{ $item->stock_status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data merchandise.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div
            class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3 pt-3 border-top"
            style="border-color: var(--cube-border) !important;"
        >
            <form
                action="{{ route('admin.dashboard') }}"
                method="GET"
                class="d-flex align-items-center gap-2 small text-muted"
            >
                <label for="dashboardPerPage" class="mb-0">Tampilkan</label>
                <select
                    id="dashboardPerPage"
                    name="per_page"
                    class="form-select form-select-sm gdg-filter-select w-auto js-auto-submit"
                >
                    @foreach ($perPageOptions as $option)
                        <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @if ($recentMerchandises->total() > 0)
                    <span>
                        per halaman &middot;
                        {{ $recentMerchandises->firstItem() }}–{{ $recentMerchandises->lastItem() }}
                        dari {{ $recentMerchandises->total() }} item
                    </span>
                @endif
            </form>

            @if ($recentMerchandises->hasPages())
                <nav aria-label="Navigasi halaman dashboard">
                    {{ $recentMerchandises->onEachSide(1)->links() }}
                </nav>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-auto-submit').forEach((select) => {
            select.addEventListener('change', () => {
                select.form?.submit();
            });
        });
    });
</script>
@endpush
