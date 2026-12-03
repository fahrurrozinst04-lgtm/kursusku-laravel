@extends('layouts.app')

@section('title', 'Participant | KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow">Staff Participant Management</div>
        <h1 class="h3 fw-bold mb-1">Kelola Participant</h1>
        <p class="text-muted mb-0">Admin dan Operator dapat menambah dan mengedit participant. Aksi delete hanya tersedia untuk Admin.</p>
    </div>
    <a href="{{ route('participants.create') }}" class="btn btn-success">Tambah Participant</a>
</div>

<form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama atau email...">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-success" type="submit">Cari</button>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:64px">Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th class="text-center">Course</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($participants as $participant)
                <tr>
                    <td><x-avatar :participant="$participant" :size="44" /></td>
                    <td class="fw-semibold">{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->phone ?: '—' }}</td>
                    <td class="text-center">{{ $participant->enrollments_count }}</td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end flex-wrap">
                            <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @can('admin')
                                <form method="POST" action="{{ route('participants.destroy', $participant) }}"
                                      onsubmit="return confirm('Hapus participant {{ $participant->name }}? Data enrollment-nya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada participant.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($participants->hasPages())
    <div class="mt-3">{{ $participants->links() }}</div>
@endif
@endsection
