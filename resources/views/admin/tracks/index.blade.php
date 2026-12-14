@extends('admin.template')

@section('title', 'Event Tracks — Admin CUBE-IT 2026')
@section('page-title', 'Manajemen Kategori Event Tracks')

@section('content')
    <div class="admin-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="h6 fw-semibold mb-0">Daftar Kategori Event Tracks</h2>
                <p class="small text-muted mb-0">
                    Kelola zona pameran, slug URL, slogan, dan warna aksen untuk katalog merchandise.
                </p>
            </div>
            <button
                type="button"
                class="btn btn-gdg-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#addTrackModal"
            >
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Track
            </button>
        </div>

        <div class="table-responsive">
            <table id="tracksTable" class="table table-hover align-middle admin-table w-100">
                <thead>
                    <tr>
                        <th scope="col">Urutan</th>
                        <th scope="col">Nama Event Track</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Slogan</th>
                        <th scope="col">Warna</th>
                        <th scope="col">Pilar</th>
                        <th scope="col">Item</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tracks as $track)
                        @php
                            $itemCount = $merchandiseCounts[$track->name] ?? 0;
                        @endphp
                        <tr>
                            <td>{{ $track->sort_order }}</td>
                            <td>
                                <div class="fw-semibold">{{ $track->short_name }}</div>
                                <div class="small text-muted">{{ $track->name }}</div>
                            </td>
                            <td><code>{{ $track->slug }}</code></td>
                            <td class="small text-muted">{{ $track->slogan ?: '-' }}</td>
                            <td class="text-nowrap">
                                <span
                                    class="gdg-track-dot me-1 align-middle"
                                    style="background-color: {{ $track->accent_color }};"
                                ></span>
                                <span class="small">{{ $track->accent_color }}</span>
                            </td>
                            <td>
                                @if ($track->show_as_pillar)
                                    <span class="badge-stock badge-stock-ok">Aktif</span>
                                @else
                                    <span class="badge bg-light text-dark border">Tidak</span>
                                @endif
                            </td>
                            <td>{{ $itemCount }}</td>
                            <td class="text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary js-edit-track"
                                    title="Edit Track"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editTrackModal"
                                    data-update-url="{{ route('admin.tracks.update', $track) }}"
                                    data-name="{{ $track->name }}"
                                    data-short-name="{{ $track->short_name }}"
                                    data-slug="{{ $track->slug }}"
                                    data-slogan="{{ $track->slogan ?? '' }}"
                                    data-accent-color="{{ $track->accent_color }}"
                                    data-show-as-pillar="{{ $track->show_as_pillar ? '1' : '0' }}"
                                    data-sort-order="{{ $track->sort_order }}"
                                >
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    <span class="visually-hidden">Edit</span>
                                </button>
                                <form
                                    action="{{ route('admin.tracks.destroy', $track) }}"
                                    method="POST"
                                    class="d-inline js-delete-track-form"
                                    data-track-name="{{ $track->name }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Track">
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

    {{-- Modal Tambah Track --}}
    @php
        $isAddError = $errors->any() && old('_track_form_mode') === 'add';
        $isEditError = $errors->any() && old('_track_form_mode') === 'edit';
    @endphp
    <div
        class="modal fade"
        id="addTrackModal"
        tabindex="-1"
        aria-labelledby="addTrackModalLabel"
        aria-hidden="true"
        data-reopen="{{ $isAddError ? '1' : '0' }}"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border" style="border-color: var(--cube-border) !important;">
                <form action="{{ route('admin.tracks.store') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="_track_form_mode" value="add">

                    <div class="modal-header border-bottom">
                        <h2 class="modal-title h5 fw-semibold" id="addTrackModalLabel">Tambah Event Track</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-4">
                        @if ($isAddError)
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-7">
                                <label for="add_name" class="form-label small fw-medium">
                                    Nama Lengkap Track <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="add_name"
                                    name="name"
                                    value="{{ $isAddError ? old('name') : '' }}"
                                    class="form-control gdg-filter-input"
                                    placeholder="Contoh: CUBE-IT 2026: Robotics"
                                    required
                                >
                            </div>

                            <div class="col-md-5">
                                <label for="add_short_name" class="form-label small fw-medium">
                                    Nama Singkat <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="add_short_name"
                                    name="short_name"
                                    value="{{ $isAddError ? old('short_name') : '' }}"
                                    class="form-control gdg-filter-input"
                                    placeholder="Contoh: Robotics"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="add_slug" class="form-label small fw-medium">
                                    Slug URL (Otomatis jika kosong)
                                </label>
                                <input
                                    type="text"
                                    id="add_slug"
                                    name="slug"
                                    value="{{ $isAddError ? old('slug') : '' }}"
                                    class="form-control gdg-filter-input"
                                    placeholder="Contoh: robotics"
                                >
                            </div>

                            <div class="col-md-3">
                                <label for="add_accent_color" class="form-label small fw-medium">
                                    Warna Aksen <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="color"
                                    id="add_accent_color"
                                    name="accent_color"
                                    value="{{ $isAddError ? old('accent_color', '#4285F4') : '#4285F4' }}"
                                    class="form-control form-control-color w-100"
                                    required
                                >
                            </div>

                            <div class="col-md-3">
                                <label for="add_sort_order" class="form-label small fw-medium">Urutan</label>
                                <input
                                    type="number"
                                    id="add_sort_order"
                                    name="sort_order"
                                    min="0"
                                    value="{{ $isAddError ? old('sort_order', $nextOrder) : $nextOrder }}"
                                    class="form-control gdg-filter-input"
                                >
                            </div>

                            <div class="col-12">
                                <label for="add_slogan" class="form-label small fw-medium">Slogan (Opsional)</label>
                                <input
                                    type="text"
                                    id="add_slogan"
                                    name="slogan"
                                    value="{{ $isAddError ? old('slogan') : '' }}"
                                    class="form-control gdg-filter-input"
                                    placeholder="Slogan singkat berbahasa Inggris untuk kartu pilar"
                                >
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input
                                        type="checkbox"
                                        id="add_show_as_pillar"
                                        name="show_as_pillar"
                                        value="1"
                                        class="form-check-input"
                                        @checked($isAddError ? (bool) old('show_as_pillar') : true)
                                    >
                                    <label class="form-check-label small" for="add_show_as_pillar">
                                        Tampilkan sebagai kartu pilar di halaman utama publik
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-gdg-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gdg-primary btn-sm">
                            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan Track
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit Track --}}
    <div
        class="modal fade"
        id="editTrackModal"
        tabindex="-1"
        aria-labelledby="editTrackModalLabel"
        aria-hidden="true"
        data-reopen="{{ $isEditError ? '1' : '0' }}"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border" style="border-color: var(--cube-border) !important;">
                <form
                    id="editTrackForm"
                    action="{{ $isEditError ? old('_edit_track_url', '#') : '#' }}"
                    method="POST"
                    novalidate
                >
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_track_form_mode" value="edit">
                    <input
                        type="hidden"
                        id="editTrackUrl"
                        name="_edit_track_url"
                        value="{{ $isEditError ? old('_edit_track_url', '') : '' }}"
                    >

                    <div class="modal-header border-bottom">
                        <h2 class="modal-title h5 fw-semibold" id="editTrackModalLabel">Edit Event Track</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-4">
                        @if ($isEditError)
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-7">
                                <label for="edit_name" class="form-label small fw-medium">
                                    Nama Lengkap Track <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="edit_name"
                                    name="name"
                                    value="{{ $isEditError ? old('name') : '' }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                            </div>

                            <div class="col-md-5">
                                <label for="edit_short_name" class="form-label small fw-medium">
                                    Nama Singkat <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="edit_short_name"
                                    name="short_name"
                                    value="{{ $isEditError ? old('short_name') : '' }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="edit_slug" class="form-label small fw-medium">
                                    Slug URL <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="edit_slug"
                                    name="slug"
                                    value="{{ $isEditError ? old('slug') : '' }}"
                                    class="form-control gdg-filter-input"
                                    required
                                >
                            </div>

                            <div class="col-md-3">
                                <label for="edit_accent_color" class="form-label small fw-medium">
                                    Warna Aksen <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="color"
                                    id="edit_accent_color"
                                    name="accent_color"
                                    value="{{ $isEditError ? old('accent_color', '#4285F4') : '#4285F4' }}"
                                    class="form-control form-control-color w-100"
                                    required
                                >
                            </div>

                            <div class="col-md-3">
                                <label for="edit_sort_order" class="form-label small fw-medium">Urutan</label>
                                <input
                                    type="number"
                                    id="edit_sort_order"
                                    name="sort_order"
                                    min="0"
                                    value="{{ $isEditError ? old('sort_order', 0) : 0 }}"
                                    class="form-control gdg-filter-input"
                                >
                            </div>

                            <div class="col-12">
                                <label for="edit_slogan" class="form-label small fw-medium">Slogan (Opsional)</label>
                                <input
                                    type="text"
                                    id="edit_slogan"
                                    name="slogan"
                                    value="{{ $isEditError ? old('slogan') : '' }}"
                                    class="form-control gdg-filter-input"
                                >
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input
                                        type="checkbox"
                                        id="edit_show_as_pillar"
                                        name="show_as_pillar"
                                        value="1"
                                        class="form-check-input"
                                        @checked($isEditError && (bool) old('show_as_pillar'))
                                    >
                                    <label class="form-check-label small" for="edit_show_as_pillar">
                                        Tampilkan sebagai kartu pilar di halaman utama publik
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-gdg-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gdg-primary btn-sm">
                            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Perbarui Track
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
            new DataTable('#tracksTable', {
                pageLength: 10,
                lengthMenu: [5, 10, 100],
                order: [[0, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [4, 7] }
                ]
            });
        }

        const addModalEl = document.getElementById('addTrackModal');
        const editModalEl = document.getElementById('editTrackModal');
        const editForm = document.getElementById('editTrackForm');
        const editTrackUrl = document.getElementById('editTrackUrl');
        const editFields = {
            name: document.getElementById('edit_name'),
            shortName: document.getElementById('edit_short_name'),
            slug: document.getElementById('edit_slug'),
            slogan: document.getElementById('edit_slogan'),
            accentColor: document.getElementById('edit_accent_color'),
            showAsPillar: document.getElementById('edit_show_as_pillar'),
            sortOrder: document.getElementById('edit_sort_order'),
        };

        document.addEventListener('click', (event) => {
            const btn = event.target.closest('.js-edit-track');
            if (! btn) {
                return;
            }

            const data = btn.dataset;
            editForm.action = data.updateUrl || '#';
            editTrackUrl.value = data.updateUrl || '';
            editFields.name.value = data.name || '';
            editFields.shortName.value = data.shortName || '';
            editFields.slug.value = data.slug || '';
            editFields.slogan.value = data.slogan || '';
            editFields.accentColor.value = data.accentColor || '#4285F4';
            editFields.showAsPillar.checked = data.showAsPillar === '1';
            editFields.sortOrder.value = data.sortOrder || '0';
        });

        document.addEventListener('submit', (event) => {
            const deleteForm = event.target.closest('.js-delete-track-form');
            if (! deleteForm) {
                return;
            }

            const name = deleteForm.dataset.trackName || 'track ini';
            if (! window.confirm('Yakin ingin menghapus Event Track "' + name + '"?')) {
                event.preventDefault();
            }
        });

        if (typeof window.bootstrap !== 'undefined') {
            if (addModalEl && addModalEl.dataset.reopen === '1') {
                window.bootstrap.Modal.getOrCreateInstance(addModalEl).show();
            }
            if (editModalEl && editModalEl.dataset.reopen === '1') {
                window.bootstrap.Modal.getOrCreateInstance(editModalEl).show();
            }
        }
    });
</script>
@endpush
