@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Edit Barang</h1>
</div>

<div class="card p-4 shadow-sm">

    <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama_barang" value="{{ $barang->nama_barang }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis</label>
            <input type="text" class="form-control" name="jenis" value="{{ $barang->jenis }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Satuan</label>
            <select class="form-select" name="id_satuan" required>
                @foreach($satuan as $s)
                <option value="{{ $s->id_satuan }}" 
                    {{ $s->id_satuan == $barang->id_satuan ? 'selected' : '' }}>
                    {{ $s->nama_satuan }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" value="{{ $barang->harga }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="1" {{ $barang->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $barang->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

</div>
@endsection
