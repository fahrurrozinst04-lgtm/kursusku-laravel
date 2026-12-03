@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="mb-4">
    <div class="eyebrow">Staff Dashboard · {{ strtoupper($user->role) }}</div>
    <h1 class="h3 fw-bold mb-1">Halo, {{ $user->name }}</h1>
    <p class="text-muted mb-0">
        @can('admin')
            Anda login sebagai <strong>Admin</strong>: dapat mengelola seluruh data, menghapus data, dan mengelola akun staff.
        @else
            Anda login sebagai <strong>Operator</strong>: dapat menambah dan mengedit data, tetapi tidak dapat menghapus data atau mengelola akun staff.
        @endcan
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Course</div>
            <div class="fs-3 fw-bold">{{ $stats['courses'] }}</div>
            <a href="{{ route('courses.index') }}" class="small text-decoration-none">Kelola &rarr;</a>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Course Open</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['open_courses'] }}</div>
            <a href="{{ route('courses.index', ['status' => 'open']) }}" class="small text-decoration-none">Filter open &rarr;</a>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Participant</div>
            <div class="fs-3 fw-bold">{{ $stats['participants'] }}</div>
            <a href="{{ route('participants.index') }}" class="small text-decoration-none">Kelola &rarr;</a>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Enrollment</div>
            <div class="fs-3 fw-bold">{{ $stats['enrollments'] }}</div>
            <a href="{{ route('enrollments.index') }}" class="small text-decoration-none">Lihat laporan &rarr;</a>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        @include('partials.rbac-matrix', ['role' => $user->role])
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-bold mb-3">Pendaftaran Terbaru</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <tbody>
                        @forelse ($latest as $enrollment)
                            <tr>
                                <td style="width:52px"><x-avatar :participant="$enrollment->participant" :size="40" /></td>
                                <td>
                                    <div class="fw-semibold">{{ $enrollment->participant->name }}</div>
                                    <div class="small text-muted">{{ $enrollment->course->name }}</div>
                                </td>
                                <td class="text-end small text-muted">{{ $enrollment->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-muted text-center py-4">Belum ada pendaftaran.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
