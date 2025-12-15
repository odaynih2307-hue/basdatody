@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Edit Satuan</h1>
</div>

<div class="card shadow-sm p-4 rounded-3">
    <form action="{{ url('satuan/update/'.$satuan->id_satuan) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Satuan</label>
            <input type="text" name="nama_satuan" value="{{ $satuan->nama_satuan }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ $satuan->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $satuan->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ url('satuan') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
