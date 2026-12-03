@extends('layouts.app')

@section('title', 'Akun Staff | KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow">Khusus Admin</div>
        <h1 class="h3 fw-bold mb-1">Akun Staff</h1>
        <p class="text-muted mb-0">Kelola akun Admin dan Operator. Operator tidak dapat membuka halaman ini.</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-success">Tambah Akun Staff</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Login terakhir</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($staff as $account)
                <tr>
                    <td class="fw-semibold">{{ $account->name }} @if ($account->id === auth()->id()) <span class="badge text-bg-light border">Anda</span> @endif</td>
                    <td>{{ $account->username }}</td>
                    <td>{{ $account->email }}</td>
                    <td><span class="badge {{ $account->role === 'admin' ? 'text-bg-dark' : 'text-bg-info' }}">{{ strtoupper($account->role) }}</span></td>
                    <td><span class="badge {{ $account->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($account->status) }}</span></td>
                    <td class="small text-muted">{{ $account->last_login_at?->format('d/m/Y H:i') ?? '—' }}</td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('staff.edit', $account) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @if ($account->id !== auth()->id())
                                <form method="POST" action="{{ route('staff.destroy', $account) }}"
                                      onsubmit="return confirm('Hapus akun {{ $account->username }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
