@extends('layouts.app')

@section('title', 'Tambah Akun Staff')

@section('content')
<div class="mx-auto" style="max-width: 760px">
    <div class="eyebrow">Khusus Admin</div>
    <h1 class="h3 fw-bold mb-3">Tambah Akun Staff</h1>

    <form method="POST" action="{{ route('staff.store') }}" class="card card-body" novalidate>
        @csrf
        @include('staff._form', ['staff' => null])
        <div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
