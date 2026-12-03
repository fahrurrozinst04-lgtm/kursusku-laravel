@extends('layouts.app')

@section('title', 'Tambah Participant')

@section('content')
<div class="mx-auto" style="max-width: 760px">
    <div class="eyebrow">Staff Participant Management</div>
    <h1 class="h3 fw-bold mb-3">Tambah Participant</h1>

    <form method="POST" action="{{ route('participants.store') }}" enctype="multipart/form-data" class="card card-body" novalidate>
        @csrf
        @include('participants._form', ['participant' => null])
        <div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
