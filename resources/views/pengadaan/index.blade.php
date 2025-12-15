@extends('layouts.app')

@section('content')

<div class="page-header mb-3">
    <h1 class="page-title">Daftar Pengadaan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">

    {{-- Tombol Tambah Pengadaan --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ url('pengadaan/create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pengadaan
        </a>
    </div>

    {{-- TABEL --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Total Nilai</th>
                    <th>Vendor</th>
                    <th>User</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pengadaan as $item)
                <tr>
                    <td>{{ $item->id_pengadaan }}</td>

                    {{-- Tanggal --}}
                    <td>{{ $item->time_stamp }}</td>

                    {{-- Status --}}
                    <td>
                        @if($item->status == 'A')
                            <span class="badge bg-success">Aktif</span>
                        @elseif($item->status == 'P')
                            <span class="badge bg-warning">Proses</span>
                        @elseif($item->status == 'S')
                            <span class="badge bg-info">Selesai</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>

                    {{-- Total Nilai --}}
                    <td>Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>

                    {{-- Vendor --}}
                    <td>{{ $item->nama_vendor ?? '-' }}</td>

                    {{-- User --}}
                    <td>{{ $item->username ?? '-' }}</td>

                    {{-- AKSI --}}
                    <td>
                        <div class="btn-group">

                            {{-- DETAIL --}}
                            <a href="{{ url('pengadaan/detail/'.$item->id_pengadaan) }}"
                               class="btn btn-sm btn-info">
                                Detail
                            </a>

                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
