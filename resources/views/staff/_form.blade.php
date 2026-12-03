{{-- Field bersama untuk tambah & edit akun staff. $staff boleh null (tambah). --}}
@php $isSelf = $staff && auth()->id() === $staff->id; @endphp
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name', $staff?->name) }}" maxlength="100"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="username" class="form-label fw-semibold">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username', $staff?->username) }}" maxlength="50"
               class="form-control @error('username') is-invalid @enderror">
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="email" class="form-label fw-semibold">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $staff?->email) }}" maxlength="255"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="role" class="form-label fw-semibold">Role</label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" @disabled($isSelf)>
            @foreach (['admin' => 'Admin', 'operator' => 'Operator'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $staff?->role ?? 'operator') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" @disabled($isSelf)>
            @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $staff?->status ?? 'aktif') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @if ($isSelf)
        <div class="col-12 mb-3 form-text mt-0">Role dan status akun Anda sendiri tidak dapat diubah.</div>
    @endif
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="phone" class="form-label fw-semibold">No. HP</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $staff?->phone) }}" maxlength="20"
               class="form-control @error('phone') is-invalid @enderror">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="jabatan" class="form-label fw-semibold">Jabatan</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $staff?->jabatan) }}" maxlength="100" class="form-control">
    </div>
    <div class="col-md-4 mb-3">
        <label for="instansi" class="form-label fw-semibold">Instansi</label>
        <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $staff?->instansi) }}" maxlength="100" class="form-control">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label fw-semibold">Password @if ($staff)<span class="text-muted fw-normal">(kosongkan bila tidak diubah)</span>@endif</label>
        <input type="password" id="password" name="password" autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Minimal 8 karakter, huruf besar-kecil, angka, dan simbol.</div>
    </div>
    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label fw-semibold">Ulangi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
    </div>
</div>
