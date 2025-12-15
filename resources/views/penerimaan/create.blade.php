@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Tambah Penerimaan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">
    <form action="{{ route('penerimaan.load') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Pengadaan</label>
            <select name="id_pengadaan" class="form-select" required>
                <option value="">-- Pilih Pengadaan --</option>
                @foreach($pengadaan as $p)
                <option value="{{ $p->id_pengadaan }}">
                    #{{ $p->id_pengadaan }} — {{ $p->time_stamp ?? '-' }} — Vendor: {{ $p->id_vendor }}
                </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Muat Barang</button>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
