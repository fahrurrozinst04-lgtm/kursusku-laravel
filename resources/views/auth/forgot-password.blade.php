@extends('layouts.app')
@section('title', 'Lupa Password | KursusKu')

@section('content')
<div class="card card-auth">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold mb-1">Lupa password</h1>
        <p class="text-muted small mb-4">Masukkan email akun Anda. Kami kirim tautan untuk membuat password baru.</p>

        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" autofocus required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-success w-100">Kirim tautan reset</button>
        </form>

        <p class="text-center small mt-3 mb-0"><a href="{{ route('login') }}">← Kembali ke login</a></p>
    </div>
</div>
@include('partials.auth-extras')
@endsection
