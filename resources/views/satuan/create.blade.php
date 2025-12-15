@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Tambah Satuan</h1>
</div>

<div class="card shadow-sm p-4 rounded-3">
    <form action="{{ url('satuan/store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Satuan</label>
            <input type="text" name="nama_satuan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ url('satuan') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
