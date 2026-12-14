@if ($errors->any())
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
        <label for="id_barang" class="form-label small fw-medium">ID Barang <span class="text-danger">*</span></label>
        <input
            type="text"
            id="id_barang"
            name="id_barang"
            value="{{ old('id_barang', $merchandise->id_barang ?? $suggestedId ?? '') }}"
            class="form-control gdg-filter-input @error('id_barang') is-invalid @enderror"
            placeholder="Contoh: MRC-008"
            required
        >
        @error('id_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="nama_barang" class="form-label small fw-medium">
            Nama Barang <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="nama_barang"
            name="nama_barang"
            value="{{ old('nama_barang', $merchandise->nama_barang ?? '') }}"
            class="form-control gdg-filter-input @error('nama_barang') is-invalid @enderror"
            placeholder="Contoh: Official Oversized Tee CUBE-IT 2026"
            required
        >
        @error('nama_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label small fw-medium">
            Kategori <span class="text-danger">*</span>
        </label>
        <select
            id="kategori"
            name="kategori"
            class="form-select gdg-filter-select @error('kategori') is-invalid @enderror"
            required
        >
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('kategori', $merchandise->kategori ?? '') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="event_terkait" class="form-label small fw-medium">
            Event Terkait (Track) <span class="text-danger">*</span>
        </label>
        <select
            id="event_terkait"
            name="event_terkait"
            class="form-select gdg-filter-select @error('event_terkait') is-invalid @enderror"
            required
        >
            <option value="">-- Pilih Event Track --</option>
            @foreach ($tracks as $track)
                <option
                    value="{{ $track }}"
                    @selected(old('event_terkait', $merchandise->event_terkait ?? '') === $track)
                >
                    {{ $track }}
                </option>
            @endforeach
        </select>
        @error('event_terkait')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label small fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
        <input
            type="number"
            id="harga"
            name="harga"
            min="0"
            step="500"
            value="{{ old('harga', $merchandise->harga ?? '') }}"
            class="form-control gdg-filter-input @error('harga') is-invalid @enderror"
            placeholder="Contoh: 150000"
            required
        >
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label small fw-medium">Stok <span class="text-danger">*</span></label>
        <input
            type="number"
            id="stok"
            name="stok"
            min="0"
            value="{{ old('stok', $merchandise->stok ?? 0) }}"
            class="form-control gdg-filter-input @error('stok') is-invalid @enderror"
            placeholder="Contoh: 50"
            required
        >
        <div class="form-text">Stok 0 = Sold Out, 1–5 = Stok Menipis, &gt; 5 = Tersedia.</div>
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label small fw-medium">
            Gambar Produk
            @if (! isset($merchandise))
                <span class="text-danger">*</span>
            @endif
        </label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            accept=".png,.jpg,.jpeg,.webp,.svg"
            class="form-control gdg-filter-input @error('gambar') is-invalid @enderror"
            @required(! isset($merchandise))
        >
        <div class="form-text">Format: PNG, JPG, JPEG, WEBP, atau SVG (maks. 2 MB).</div>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (isset($merchandise) && $merchandise->gambar)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img
                    src="{{ asset(ltrim($merchandise->gambar, '/')) }}"
                    alt="{{ $merchandise->nama_barang }}"
                    width="96"
                    height="72"
                    class="rounded border object-fit-cover"
                >
                <span class="small text-muted">Gambar saat ini. Unggah file baru jika ingin mengganti.</span>
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label small fw-medium">Deskripsi (Opsional)</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="3"
            class="form-control gdg-filter-input @error('deskripsi') is-invalid @enderror"
            placeholder="Tuliskan spesifikasi bahan, ukuran, atau keunggulan produk..."
        >{{ old('deskripsi', $merchandise->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--cube-border) !important;">
    <a href="{{ route('admin.merchandises.index') }}" class="btn btn-gdg-outline btn-sm">Batal</a>
    <button type="submit" class="btn btn-gdg-primary btn-sm">
        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $submitLabel }}
    </button>
</div>
