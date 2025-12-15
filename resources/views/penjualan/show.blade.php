@extends('layouts.app')

@section('content')
<div class="page-header mb-3 d-flex justify-content-between align-items-center">
    <h1 class="page-title">Detail Penjualan #{{ $penjualan->id_penjualan }}</h1>
    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card p-3 shadow-sm mb-3">
    <table class="table table-bordered">
        <tr><th>ID Penjualan</th><td>{{ $penjualan->id_penjualan }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $penjualan->created_at }}</td></tr>
        <tr><th>User</th><td>{{ $penjualan->username ?? '-' }}</td></tr>
        <tr><th>Margin</th><td>{{ $penjualan->margin_persen ?? '-' }}%</td></tr>
        <tr><th>Subtotal</th><td>Rp {{ number_format($penjualan->sub_totalnilai,0,',','.') }}</td></tr>
        <tr><th>PPN</th><td>{{ $penjualan->ppn }}%</td></tr>
        <tr><th>Total</th><td>Rp {{ number_format($penjualan->total_nilai,0,',','.') }}</td></tr>
    </table>
</div>

<div class="card p-3 shadow-sm">
    <h5>Detail Barang</h5>
    <div class="table-responsive">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $no=1; $total=0; @endphp
                @foreach($detail as $d)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $d->nama_barang }}</td>
                    <td>Rp {{ number_format($d->harga_satuan,0,',','.') }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>Rp {{ number_format($d->sub_total,0,',','.') }}</td>
                </tr>
                @php $total += $d->sub_total; @endphp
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
