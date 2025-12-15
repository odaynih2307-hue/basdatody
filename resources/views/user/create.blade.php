@extends('layouts.app')

@section('content')

<div class="page-header mb-4">
    <h1 class="page-title">Tambah User</h1>
</div>

<div class="card shadow-sm p-4 rounded-3">

    <form action="{{ url('user/store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="text" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ID Role</label>
            <select name="idrole" class="form-select" required>
                <option value="" disabled selected>-- Pilih Role --</option>
                @foreach($role as $r)
                <option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ url('user') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>

@endsection
