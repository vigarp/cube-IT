@extends('admin.template')

@section('title', 'Tambah Merchandise — Admin CUBE-IT 2026')
@section('page-title', 'Tambah Data Merchandise')

@section('content')
    <div class="admin-card p-4" style="max-width: 820px;">
        <form action="{{ route('admin.merchandises.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.merchandises._form', ['submitLabel' => 'Simpan Data'])
        </form>
    </div>
@endsection
