@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Edit Vendor</h1>
</div>

<div class="card shadow-sm p-4 rounded-3">
    <form action="{{ url('vendor/update/'.$vendor->id_vendor) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Vendor</label>
            <input type="text" name="nama_vendor" value="{{ $vendor->nama_vendor }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Badan Hukum</label>
            <input type="text" name="badan_hukum" value="{{ $vendor->badan_hukum }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="A" {{ $vendor->status == 'A' ? 'selected' : '' }}>Aktif</option>
                <option value="N" {{ $vendor->status == 'N' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ url('vendor') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
