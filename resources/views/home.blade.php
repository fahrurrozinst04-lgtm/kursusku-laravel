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
                <a href="{{ route('registration.create') }}" class="btn btn-success">
                    Daftar Kursus
                </a>
                <a href="#kursus-open" class="btn btn-outline-dark">
                    Lihat Kursus Dibuka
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
                    <span class="small text-muted">Semua status</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Kursus Open</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['open_courses'] }}</div>
                    <a href="#kursus-open" class="small text-decoration-none">Lihat daftar &rarr;</a>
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
                    <span class="small text-muted">Pendaftaran masuk</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5" id="kursus-open">
    <h2 class="h4 fw-bold mb-3">Kursus yang Sedang Dibuka</h2>
    <div class="row g-3">
        @forelse ($openCourses as $course)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-light border mb-2 align-self-start">{{ $course->code }}</span>
                        <h3 class="h5">{{ $course->name }}</h3>
                        <p class="text-secondary small mb-2">{{ \Illuminate\Support\Str::limit($course->description, 90) }}</p>
                        <div class="small text-muted mb-3">
                            Rp {{ number_format($course->fee, 0, ',', '.') }} · Kuota {{ $course->quota }}
                            · Mulai {{ $course->start_date?->format('d/m/Y') }}
                        </div>
                        <a href="{{ route('registration.create', ['course' => $course->id]) }}"
                           class="btn btn-sm btn-success mt-auto align-self-start">Daftar</a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-secondary mb-0">Belum ada kursus yang dibuka.</div></div>
        @endforelse
    </div>
</section>
@endsection
