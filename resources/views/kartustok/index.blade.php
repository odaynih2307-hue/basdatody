@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Kartu Stok</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Jenis</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Stok</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                </tr>
            </thead>

            <tbody>
                @foreach($kartustok as $item)
                <tr>
                    <td>{{ $item->idkartu_stok }}</td>
                    <td>{{ $item->jenis_transaksi }}</td>
                    <td>{{ $item->masuk }}</td>
                    <td>{{ $item->keluar }}</td>
                    <td>{{ $item->stock }}</td>
                    <td>{{ $item->created_at }}</td>

                    {{-- tampilkan nama barang hasil JOIN --}}
                    <td>{{ $item->nama_barang ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
@endsection
