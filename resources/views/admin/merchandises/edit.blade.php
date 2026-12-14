@extends('admin.template')

@section('title', 'Edit Merchandise — Admin CUBE-IT 2026')
@section('page-title', 'Edit Data Merchandise')

@section('content')
    <div class="admin-card p-4" style="max-width: 820px;">
        <form
            action="{{ route('admin.merchandises.update', $merchandise) }}"
            method="POST"
            enctype="multipart/form-data"
            novalidate
        >
            @csrf
            @method('PUT')
            @include('admin.merchandises._form', ['submitLabel' => 'Perbarui Data'])
        </form>
    </div>
@endsection
