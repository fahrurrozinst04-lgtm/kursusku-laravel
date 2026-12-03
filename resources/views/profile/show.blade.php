@extends('layouts.app')
@section('title', 'Profil Saya | KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Profil Saya</h1>
        <p class="text-muted small mb-0">Perbarui identitas, kontak, email login, dan password Anda.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 fw-bold mb-3">Identitas &amp; Kontak</h2>
                <form method="POST" action="{{ route('profile.update') }}" novalidate>
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama Lengkap *</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email Login *</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                            <div class="form-text">Setelah disimpan, email baru digunakan pada login berikutnya.</div>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Nomor HP</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" placeholder="Contoh: 081234567890">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="jabatan">Jabatan</label>
                            <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                                   class="form-control @error('jabatan') is-invalid @enderror">
                            @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="instansi">Instansi / Unit</label>
                            <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $user->instansi) }}"
                                   class="form-control @error('instansi') is-invalid @enderror">
                            @error('instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-3">Simpan Profil</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h6 fw-bold mb-3">Informasi Akses</h2>
                <dl class="row small mb-0">
                    <dt class="col-5 text-muted fw-normal">Username</dt>
                    <dd class="col-7 text-end">{{ $user->username ?? '-' }}</dd>
                    <dt class="col-5 text-muted fw-normal">Role</dt>
                    <dd class="col-7 text-end"><span class="badge text-bg-dark">{{ strtoupper($user->role) }}</span></dd>
                    <dt class="col-5 text-muted fw-normal">Status</dt>
                    <dd class="col-7 text-end"><span class="badge text-bg-success">{{ strtoupper($user->status) }}</span></dd>
                    <dt class="col-5 text-muted fw-normal">Login terakhir</dt>
                    <dd class="col-7 text-end">{{ $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at)->format('d/m/Y H:i') : '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 fw-bold mb-1">Ganti Password</h2>
                <p class="text-muted small">Minimal 8 karakter, huruf besar-kecil, angka, dan simbol.</p>
                <form method="POST" action="{{ route('profile.password') }}" novalidate>
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <input type="password" name="current_password" placeholder="Password saat ini"
                               class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password">
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <input type="password" name="password" placeholder="Password baru"
                               class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                               class="form-control" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-outline-dark w-100">Ganti Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@include('partials.auth-extras')
@endsection
