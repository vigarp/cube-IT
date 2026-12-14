@extends('admin.template')

@section('title', 'Data Merchandise — Admin CUBE-IT 2026')
@section('page-title', 'Data Merchandise Event')

@section('content')
    <div class="admin-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="h6 fw-semibold mb-0">Daftar Inventaris Merchandise CUBE-IT 2026</h2>
                <p class="small text-muted mb-0">Kelola data merchandise, stok, harga, dan ekspor laporan PDF.</p>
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
            </div>
        </div>

        <div class="table-responsive">
            <table id="merchandiseTable" class="table table-hover align-middle admin-table w-100">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">ID Barang</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Event Terkait</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($merchandises as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold text-nowrap">{{ $item->id_barang }}</td>
                            <td>
                                <img
                                    src="{{ asset(ltrim($item->gambar, '/')) }}"
                                    alt="{{ $item->nama_barang }}"
                                    width="56"
                                    height="42"
                                    class="rounded border object-fit-cover"
                                >
                            </td>
                            <td>
                                <div class="fw-medium">{{ $item->nama_barang }}</div>
                                <div class="small text-muted">{{ $item->kategori }}</div>
                            </td>
                            <td class="small">{{ $item->event_terkait }}</td>
                            <td class="text-nowrap">{{ $item->formatted_price }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                <span class="badge-stock {{ $item->stock_badge_class }}">
                                    {{ $item->stock_status }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a
                                    href="{{ route('admin.merchandises.show', $item) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Lihat Detail"
                                >
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                    <span class="visually-hidden">Detail</span>
                                </a>
                                <a
                                    href="{{ route('admin.merchandises.edit', $item) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Edit Data"
                                >
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    <span class="visually-hidden">Edit</span>
                                </a>
                                <form
                                    action="{{ route('admin.merchandises.destroy', $item) }}"
                                    method="POST"
                                    class="d-inline js-delete-form"
                                    data-item-name="{{ $item->nama_barang }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                        <span class="visually-hidden">Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"
></script>
<script
    src="https://cdn.datatables.net/2.3.8/js/dataTables.js"
    integrity="sha384-psSvVXCvq5rKxaGCE/6++WaL+UPL386fLbcVoODJQQOf/3XrJWK16KQTO/kkFXGm"
    crossorigin="anonymous"
></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof DataTable !== 'undefined') {
            new DataTable('#merchandiseTable', {
                pageLength: 10,
                lengthMenu: [5, 10, 100],
                order: [[1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [2, 8] }
                ]
            });
        }

        document.querySelectorAll('.js-delete-form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const name = form.dataset.itemName || 'item ini';
                if (! window.confirm('Yakin ingin menghapus merchandise "' + name + '"?')) {
                    event.preventDefault();
                }
            });
        });
    });
</script>
@endpush
