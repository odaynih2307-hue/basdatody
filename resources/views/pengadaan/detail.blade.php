@extends('layouts.app')

@section('content')

<div class="page-header mb-3 d-flex justify-content-between align-items-center">
    <h1 class="page-title">Detail Pengadaan #{{ $pengadaan->id_pengadaan }}</h1>

    <a href="{{ url('pengadaan') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card shadow-sm p-3 rounded-3 mb-4">
    <h5 class="fw-bold mb-3">Informasi Pengadaan</h5>

    <table class="table table-bordered">
        <tr>
            <th style="width: 200px">ID Pengadaan</th>
            <td>{{ $pengadaan->id_pengadaan }}</td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td>{{ $pengadaan->time_stamp }}</td>
        </tr>
        <tr>
            <th>Vendor</th>
            <td>{{ $pengadaan->nama_vendor }}</td>
        </tr>
        <tr>
            <th>User</th>
            <td>{{ $pengadaan->username }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($pengadaan->status == 'P')
                    <span class="badge bg-warning">Proses</span>
                @elseif($pengadaan->status == 'S')
                    <span class="badge bg-info">Selesai</span>
                @elseif($pengadaan->status == 'A')
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-danger">Tidak Aktif</span>
                @endif
            </td>
        </tr>
    </table>
</div>


<div class="card shadow-sm p-3 rounded-3">
    <h5 class="fw-bold mb-3">Detail Barang</h5>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @php $no = 1; $total = 0; @endphp

                @foreach($detail as $d)
                @php
                    $subtotal = $d->harga * $d->jumlah;
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $d->nama_barang }}</td>
                    <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                    <td>{{ $d->nama_satuan }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach

                @if(count($detail) == 0)
                <tr>
                    <td colspan="6" class="text-muted">Tidak ada barang.</td>
                </tr>
                @endif
            </tbody>

            <tfoot>
                <tr class="table-dark">
                    <th colspan="5">Total Pengadaan</th>
                    <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection
