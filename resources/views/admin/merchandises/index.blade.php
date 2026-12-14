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
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary js-edit-merch"
                                    title="Edit Data"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editMerchModal"
                                    data-update-url="{{ route('admin.merchandises.update', $item) }}"
                                    data-id-barang="{{ $item->id_barang }}"
                                    data-nama="{{ $item->nama_barang }}"
                                    data-kategori="{{ $item->kategori }}"
                                    data-track="{{ $item->event_terkait }}"
                                    data-harga="{{ $item->harga }}"
                                    data-stok="{{ $item->stok }}"
                                    data-deskripsi="{{ $item->deskripsi ?? '' }}"
                                    data-gambar="{{ asset(ltrim($item->gambar, '/')) }}"
                                >
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    <span class="visually-hidden">Edit</span>
                                </button>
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

    {{-- Modal Edit Merchandise (Bootstrap) --}}
    @php
        $isModalEditError = $errors->any() && old('_form_mode') === 'modal_edit';
    @endphp
    <div
        class="modal fade"
        id="editMerchModal"
        tabindex="-1"
        aria-labelledby="editMerchModalLabel"
        aria-hidden="true"
        data-reopen="{{ $isModalEditError ? '1' : '0' }}"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border" style="border-color: var(--cube-border) !important;">
                <form
                    id="editMerchForm"
                    action="{{ $isModalEditError ? old('_edit_url', '#') : '#' }}"
                    method="POST"
                    enctype="multipart/form-data"
                    novalidate
                >
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_mode" value="modal_edit">
                    <input
                        type="hidden"
                        id="editFormUrl"
                        name="_edit_url"
                        value="{{ $isModalEditError ? old('_edit_url', '') : '' }}"
                    >
                    <input
                        type="hidden"
                        id="editCurrentImageInput"
                        name="_current_image"
                        value="{{ $isModalEditError ? old('_current_image', '') : '' }}"
                    >

                    <div class="modal-header border-bottom">
                        <h2 class="modal-title h5 fw-semibold" id="editMerchModalLabel">
                            Edit Data Merchandise
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-4">
                        @if ($isModalEditError)
                            <div class="alert alert-danger" role="alert">
                                <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="edit_id_barang" class="form-label small fw-medium">
                                    ID Barang <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="edit_id_barang"
                                    name="id_barang"
                                    value="{{ $isModalEditError ? old('id_barang') : '' }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                            </div>

                            <div class="col-md-8">
                                <label for="edit_nama_barang" class="form-label small fw-medium">
                                    Nama Barang <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="edit_nama_barang"
                                    name="nama_barang"
                                    value="{{ $isModalEditError ? old('nama_barang') : '' }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="edit_kategori" class="form-label small fw-medium">
                                    Kategori <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="edit_kategori"
                                    name="kategori"
                                    class="form-select gdg-filter-select"
                                    required
                                >
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option
                                            value="{{ $category }}"
                                            @selected($isModalEditError && old('kategori') === $category)
                                        >
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_event_terkait" class="form-label small fw-medium">
                                    Event Terkait (Track) <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="edit_event_terkait"
                                    name="event_terkait"
                                    class="form-select gdg-filter-select"
                                    required
                                >
                                    <option value="">-- Pilih Event Track --</option>
                                    @foreach ($tracks as $track)
                                        <option
                                            value="{{ $track }}"
                                            @selected($isModalEditError && old('event_terkait') === $track)
                                        >
                                            {{ $track }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_harga" class="form-label small fw-medium">
                                    Harga (Rp) <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="edit_harga"
                                    name="harga"
                                    min="0"
                                    step="500"
                                    value="{{ $isModalEditError ? old('harga') : '' }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="edit_stok" class="form-label small fw-medium">
                                    Stok <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="edit_stok"
                                    name="stok"
                                    min="0"
                                    value="{{ $isModalEditError ? old('stok') : 0 }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                                <div class="form-text">Stok 0 = Sold Out, 1–5 = Stok Menipis, &gt; 5 = Tersedia.</div>
                            </div>

                            <div class="col-12">
                                <label for="edit_gambar" class="form-label small fw-medium">Gambar Produk</label>
                                <input
                                    type="file"
                                    id="edit_gambar"
                                    name="gambar"
                                    accept=".png,.jpg,.jpeg,.webp,.svg"
                                    class="form-control gdg-filter-input"
                                >
                                <div class="form-text">Format: PNG, JPG, JPEG, WEBP, atau SVG (maks. 2 MB).</div>
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img
                                        id="editCurrentImagePreview"
                                        src="{{ $isModalEditError ? old('_current_image', '') : '' }}"
                                        alt="Preview gambar produk saat ini"
                                        width="84"
                                        height="63"
                                        class="rounded border object-fit-cover"
                                    >
                                    <span class="small text-muted">
                                        Gambar saat ini. Unggah file baru jika ingin mengganti.
                                    </span>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="edit_deskripsi" class="form-label small fw-medium">
                                    Deskripsi (Opsional)
                                </label>
                                <textarea
                                    id="edit_deskripsi"
                                    name="deskripsi"
                                    rows="3"
                                    class="form-control gdg-filter-input"
                                >{{ $isModalEditError ? old('deskripsi') : '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-gdg-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gdg-primary btn-sm">
                            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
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

        const editModalEl = document.getElementById('editMerchModal');
        const editForm = document.getElementById('editMerchForm');
        const editFormUrl = document.getElementById('editFormUrl');
        const editCurrentImageInput = document.getElementById('editCurrentImageInput');
        const editCurrentImagePreview = document.getElementById('editCurrentImagePreview');
        const fields = {
            idBarang: document.getElementById('edit_id_barang'),
            nama: document.getElementById('edit_nama_barang'),
            kategori: document.getElementById('edit_kategori'),
            track: document.getElementById('edit_event_terkait'),
            harga: document.getElementById('edit_harga'),
            stok: document.getElementById('edit_stok'),
            deskripsi: document.getElementById('edit_deskripsi'),
            gambar: document.getElementById('edit_gambar'),
        };

        document.addEventListener('click', (event) => {
            const editBtn = event.target.closest('.js-edit-merch');
            if (! editBtn) {
                return;
            }

            const data = editBtn.dataset;
            editForm.action = data.updateUrl || '#';
            editFormUrl.value = data.updateUrl || '';
            editCurrentImageInput.value = data.gambar || '';
            editCurrentImagePreview.src = data.gambar || '';
            editCurrentImagePreview.alt = data.nama || 'Preview gambar produk';

            fields.idBarang.value = data.idBarang || '';
            fields.nama.value = data.nama || '';
            fields.kategori.value = data.kategori || '';
            fields.track.value = data.track || '';
            fields.harga.value = data.harga || '0';
            fields.stok.value = data.stok || '0';
            fields.deskripsi.value = data.deskripsi || '';
            fields.gambar.value = '';
        });

        document.addEventListener('submit', (event) => {
            const deleteForm = event.target.closest('.js-delete-form');
            if (! deleteForm) {
                return;
            }

            const name = deleteForm.dataset.itemName || 'item ini';
            if (! window.confirm('Yakin ingin menghapus merchandise "' + name + '"?')) {
                event.preventDefault();
            }
        });

        if (editModalEl && editModalEl.dataset.reopen === '1' && typeof window.bootstrap !== 'undefined') {
            window.bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        }
    });
</script>
@endpush
