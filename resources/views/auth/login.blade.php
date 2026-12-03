@extends('layouts.app')
@section('title', 'Masuk | KursusKu')

@section('content')
<div class="card card-auth">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold mb-1">Selamat datang 👋</h1>
        <p class="text-muted small mb-4">Login khusus staff (Admin / Operator). Masuk dengan username atau email.</p>

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="login" class="form-label fw-semibold">Username / Email</label>
                <input type="text" id="login" name="login" value="{{ old('login') }}"
                       class="form-control @error('login') is-invalid @enderror"
                       placeholder="Masukkan username atau email" autocomplete="username" autofocus required>
                @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password" autocomplete="current-password" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="#password">Lihat</button>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <a href="{{ route('password.request') }}" class="small">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-success w-100">Masuk</button>
        </form>

        <p class="text-center small mt-3 mb-1">Ingin mendaftar kursus? <a href="{{ route('registration.create') }}">Daftar sebagai peserta</a></p>
        <p class="text-center small mb-0"><a href="{{ url('/') }}">← Kembali ke Beranda</a></p>
    </div>
</div>
@include('partials.auth-extras')
@endsection
