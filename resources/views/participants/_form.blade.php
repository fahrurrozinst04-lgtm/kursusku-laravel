{{-- Field bersama untuk tambah & edit Participant. $participant boleh null (tambah). --}}
<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Nama</label>
    <input type="text" id="name" name="name" value="{{ old('name', $participant?->name) }}" maxlength="100"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-7 mb-3">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $participant?->email) }}" maxlength="120"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-5 mb-3">
        <label for="phone" class="form-label fw-semibold">No. HP</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $participant?->phone) }}" maxlength="20"
               class="form-control @error('phone') is-invalid @enderror">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label for="photo" class="form-label fw-semibold">Foto Participant</label>
    <div class="d-flex align-items-center gap-3">
        @if ($participant)
            <x-avatar :participant="$participant" :size="72" />
        @else
            <img src="{{ asset('images/default-avatar.svg') }}" alt="Default avatar" width="72" height="72" class="avatar rounded-circle border">
        @endif
        <div class="flex-grow-1">
            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="form-control @error('photo') is-invalid @enderror">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">
                JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.
                @if ($participant?->photo) Memilih berkas baru akan <strong>mengganti</strong> foto saat ini. @endif
            </div>
            @if ($participant?->photo)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                    <label class="form-check-label" for="remove_photo">Hapus foto (kembali ke default avatar)</label>
                </div>
            @endif
        </div>
    </div>
</div>
