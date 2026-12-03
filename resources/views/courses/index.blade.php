@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow">Staff Course Management</div>
        <h1 class="h3 fw-bold mb-1">Kelola Course</h1>
        <p class="text-muted mb-0">Admin dan Operator dapat memperbarui course. Aksi delete hanya tersedia untuk Admin.</p>
    </div>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Tambah Course
    </a>
</div>

<form id="course-search-form" method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="search"
               id="live-search"
               name="q"
               value="{{ $search }}"
               class="form-control"
               placeholder="Cari kode atau nama kursus...">
    </div>

    <div class="col-md-3">
        <select id="status-filter" name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="open" @selected($status === 'open')>Open</option>
            <option value="closed" @selected($status === 'closed')>Closed</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
    </div>

    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div id="course-loading" class="alert alert-info py-2 d-none" role="status">
    Memuat daftar kursus...
</div>

<div id="course-error" class="alert alert-danger py-2 d-none" role="alert">
    Gagal memuat hasil kursus. Silakan coba lagi atau gunakan tombol Cari.
</div>

@include('courses._results')
@endsection
