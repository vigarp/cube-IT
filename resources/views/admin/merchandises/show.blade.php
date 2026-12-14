@extends('admin.template')

@section('title', 'Detail Merchandise — Admin CUBE-IT 2026')
@section('page-title', 'Detail Data Merchandise')

@section('content')
    <div class="admin-card p-4" style="max-width: 860px;">
        <div class="row g-4 align-items-start">
            <div class="col-md-5">
                <div class="gdg-product-thumb rounded border" style="border-color: var(--cube-border) !important;">
                    <img src="{{ asset(ltrim($merchandise->gambar, '/')) }}" alt="{{ $merchandise->nama_barang }}">
                </div>
            </div>
            <div class="col-md-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-light text-dark border">{{ $merchandise->id_barang }}</span>
                    <span class="badge bg-light text-dark border">{{ $merchandise->kategori }}</span>
                    <span class="badge-stock {{ $merchandise->stock_badge_class }}">
                        {{ $merchandise->stock_status }}
                    </span>
                </div>
                <h2 class="h4 fw-semibold mb-1">{{ $merchandise->nama_barang }}</h2>
                <p class="small text-muted mb-3">{{ $merchandise->event_terkait }}</p>

                <dl class="row small mb-3">
                    <dt class="col-sm-4 text-muted">Harga</dt>
                    <dd class="col-sm-8 fw-semibold fs-6">{{ $merchandise->formatted_price }}</dd>

                    <dt class="col-sm-4 text-muted">Stok Tersedia</dt>
                    <dd class="col-sm-8">{{ $merchandise->stok }} unit</dd>

                    <dt class="col-sm-4 text-muted">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $merchandise->deskripsi ?: '-' }}</dd>
                </dl>

                <div
                    class="d-flex flex-wrap gap-2 pt-3 border-top"
                    style="border-color: var(--cube-border) !important;"
                >
                    <a href="{{ route('admin.merchandises.index') }}" class="btn btn-gdg-outline btn-sm">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
                    </a>
                    <a href="{{ route('admin.merchandises.edit', $merchandise) }}" class="btn btn-gdg-primary btn-sm">
                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
