@props(['participant', 'size' => 40])
{{-- Foto participant; bila belum ada, otomatis memakai default avatar. --}}
<img src="{{ $participant->photo_url }}"
     alt="Foto {{ $participant->name }}"
     width="{{ $size }}" height="{{ $size }}"
     class="avatar rounded-circle border"
     loading="lazy">
