@extends('layouts.app')

@section('content')
<div class="page-header mb-3 d-flex justify-content-between align-items-center">
    <h1 class="page-title">Detail Penerimaan #{{ $penerimaan->id_penerimaan }}</h1>
    <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-3 shadow-sm">
    <table class="table table-bordered mb-3">
        <tr><th>ID Penerimaan</th><td>{{ $penerimaan->id_penerimaan }}</td></tr>
        <tr><th>ID Pengadaan</th><td>{{ $penerimaan->id_pengadaan }}</td></tr>
        <tr><th>User</th><td>{{ $penerimaan->username ?? '-' }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $penerimaan->created_at }}</td></tr>
        <tr><th>Status</th><td>{{ $penerimaan->status }}</td></tr>
    </table>

    <h5>Detail Barang</h5>
    <div class="table-responsive">
        <table class="table table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Terima</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $no=1; $total=0; @endphp
                @foreach($detail as $d)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->jumlah_terima }}</td>
                    <td>Rp {{ number_format($d->harga_satuan_terima,0,',','.') }}</td>
                    <td>Rp {{ number_format($d->sub_total_terima,0,',','.') }}</td>
                </tr>
                @php $total += $d->sub_total_terima; @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <th colspan="4">Total</th>
                    <th>Rp {{ number_format($total,0,',','.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
