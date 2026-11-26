@extends('layouts.app')
@section('title', 'Reset Password | KursusKu')

@section('content')
<div class="card card-auth">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold mb-1">Buat password baru</h1>
        <p class="text-muted small mb-4">Minimal 8 karakter: huruf besar, huruf kecil, angka, dan simbol.</p>

        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password baru</label>
                <div class="input-group">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="#password">Lihat</button>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-semibold">Ulangi password baru</label>
                <div class="input-group">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="#password_confirmation">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Simpan password</button>
        </form>
    </div>
</div>
@include('partials.auth-extras')
@endsection
