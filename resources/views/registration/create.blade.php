@extends('layouts.app')

@section('title', 'Pendaftaran Kursus | KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <div class="eyebrow">Pendaftaran Publik</div>
            <h1 class="h3 fw-bold mb-1">Daftar Kursus</h1>
            <p class="text-muted mb-0">Tidak perlu login. Isi data di bawah, lalu tekan Daftar.</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                {{-- novalidate: validasi ditampilkan dari SERVER, bukan hanya dari atribut HTML. --}}
                <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="course_id" class="form-label fw-semibold">Course</label>
                        <select name="course_id" id="course_id"
                                class="form-select @error('course_id') is-invalid @enderror">
                            <option value="">-- Pilih Course --</option>
                            @foreach ($courses as $course)
                                @php
                                    $label = $course->code.' — '.$course->name;
                                    if ($course->status === 'closed') {
                                        $label .= ' (ditutup)';
                                    } elseif ($course->enrollments_count >= $course->quota) {
                                        $label .= ' (kuota penuh)';
                                    }
                                @endphp
                                <option value="{{ $course->id }}" @selected((string) $selected === (string) $course->id)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div id="availability" class="alert alert-secondary py-2">
                        Pilih course untuk melihat kuota dan status.
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100"
                               class="form-control @error('name') is-invalid @enderror" autocomplete="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="120"
                                   class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="phone" class="form-label fw-semibold">No. HP <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20"
                                   class="form-control @error('phone') is-invalid @enderror" placeholder="081234567890">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label fw-semibold">Foto Participant <span class="text-muted fw-normal">(opsional)</span></label>
                        <div class="d-flex align-items-center gap-3">
                            <img id="photo-preview" src="{{ asset('images/default-avatar.svg') }}" alt="Pratinjau foto"
                                 width="72" height="72" class="avatar rounded-circle border">
                            <div class="flex-grow-1">
                                <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                       class="form-control @error('photo') is-invalid @enderror">
                                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success px-4">Daftar</button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pratinjau foto sebelum dikirim (hanya tampilan; validasi tetap di server).
    document.getElementById('photo').addEventListener('change', function () {
        var img = document.getElementById('photo-preview');
        var file = this.files && this.files[0];
        if (file && file.type.indexOf('image/') === 0) {
            img.src = URL.createObjectURL(file);
        } else {
            img.src = "{{ asset('images/default-avatar.svg') }}";
        }
    });
    // Tampilkan ketersediaan course terpilih (mis. dari tombol Daftar di beranda).
    window.addEventListener('load', function () {
        var sel = document.getElementById('course_id');
        if (sel && sel.value && window.jQuery) { window.jQuery(sel).trigger('change'); }
    });
</script>
@endpush
