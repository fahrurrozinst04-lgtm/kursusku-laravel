@extends('layouts.app')

@section('title', '403 - Akses ditolak | KursusKu')

@section('content')
<div class="text-center py-5" style="max-width:560px;margin:0 auto">
    <div class="display-1 fw-bold text-danger">403</div>
    <h1 class="h4 fw-bold">Akses ditolak</h1>
    <p class="text-muted">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman atau aksi ini.' }}
    </p>
    <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn btn-success">Kembali</a>
</div>
@endsection
