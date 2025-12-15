@extends('layouts.app')

@section('content')
<div class="page-header mb-3 d-flex justify-content-between align-items-center">
    <h1 class="page-title">Penerimaan — Pengadaan #{{ $pengadaan->id_pengadaan }}</h1>
    <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm p-3 rounded-3">
    <h5 class="mb-3">Informasi Pengadaan</h5>
    <table class="table table-bordered mb-4">
        <tr><th>ID Pengadaan</th><td>{{ $pengadaan->id_pengadaan }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $pengadaan->time_stamp }}</td></tr>
        <tr><th>Vendor</th><td>{{ $pengadaan->nama_vendor ?? '-' }}</td></tr>
        <tr><th>User</th><td>{{ $pengadaan->username ?? '-' }}</td></tr>
    </table>

    <form action="{{ route('penerimaan.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_pengadaan" value="{{ $pengadaan->id_pengadaan }}">

        <div class="table-responsive">
            <table class="table table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah Dipesan</th>
                        <th>Sudah Diterima</th>
                        <th>Sisa</th>
                        <th>Jumlah Diterima Sekarang</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($detail as $d)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $d->nama_barang }}</td>
                        <td>Rp {{ number_format($d->harga_satuan,0,',','.') }}</td>
                        <td>{{ $d->jumlah_dipesan }}</td>
                        <td>{{ $d->total_diterima }}</td>
                        <td>{{ $d->sisa }}</td>
                        <td>
                            <input type="hidden" name="id_barang[]" value="{{ $d->id_barang }}">
                            <input type="number" name="jumlah_terima[]" class="form-control"
                                   min="0" max="{{ $d->sisa }}" value="0">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-success" type="submit">Simpan Penerimaan</button>
            <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
