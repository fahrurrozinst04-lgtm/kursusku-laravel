@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')
<section class="py-4 py-lg-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge text-bg-success mb-3">
                Kursus teknologi untuk mahasiswa
            </span>
            <h1 class="display-5 fw-bold">
                Belajar lebih terarah bersama KursusKu
            </h1>
            <p class="lead text-secondary">
                Pilih kursus, cek ketersediaan kursi, lalu isi formulir pendaftaran.
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('enrollments.create') }}" class="btn btn-success">
                    Daftar Kursus
                </a>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-dark">
                    Jelajahi Katalog Kursus
                </a>
            </div>
        </div>
        <div class="col-lg-5">
            <img src="{{ asset('images/hero-kursus.jpg') }}"
                 class="img-fluid rounded-4 shadow-sm"
                 alt="Ilustrasi kelas KursusKu">
        </div>
    </div>
</section>

<section class="pb-4">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Kursus</div>
                    <div class="fs-3 fw-bold">{{ $stats['total_courses'] }}</div>
                    <a href="{{ route('courses.index') }}" class="small text-decoration-none">Lihat semua &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Kursus Open</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['open_courses'] }}</div>
                    <a href="{{ route('courses.index', ['status' => 'open']) }}" class="small text-decoration-none">Filter open &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Participant</div>
                    <div class="fs-3 fw-bold">{{ $stats['total_participants'] }}</div>
                    <span class="small text-muted">Peserta terdaftar</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Enrollment</div>
                    <div class="fs-3 fw-bold text-primary">{{ $stats['total_enrollments'] }}</div>
                    <a href="{{ route('enrollments.index') }}" class="small text-decoration-none">Lihat laporan &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <h2 class="h4 fw-bold mb-3">Program Belajar Unggulan</h2>
    <div class="row g-3">
        @foreach ($featured as $course)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge text-bg-light border mb-2">{{ $course['code'] }}</span>
                        <h3 class="h5">{{ $course['name'] }}</h3>
                        <p class="text-secondary mb-0">{{ $course['description'] }}</p>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>
@endsection
