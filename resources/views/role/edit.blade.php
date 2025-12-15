@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Edit Role</h1>
</div>

<div class="card shadow-sm p-4 rounded-3">

    <form action="{{ route('role.update', $role->idrole) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Role</label>
            <input type="text" name="nama_role" value="{{ $role->nama_role }}" class="form-control" required>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('role.index') }}" class="btn btn-secondary me-2">Kembali</a>
            <button type="submit" class="btn btn-warning">Update</button>
        </div>

    </form>

</div>
@endsection
