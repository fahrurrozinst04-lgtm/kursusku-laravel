@extends('layouts.app')

@section('title', 'Edit Akun Staff')

@section('content')
<div class="mx-auto" style="max-width: 760px">
    <div class="eyebrow">Khusus Admin</div>
    <h1 class="h3 fw-bold mb-3">Edit Akun Staff</h1>

    <form method="POST" action="{{ route('staff.update', $staff) }}" class="card card-body" novalidate>
        @csrf
        @method('PUT')
        @include('staff._form', ['staff' => $staff])
        <div>
            <button class="btn btn-success" type="submit">Simpan Perubahan</button>
            <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
