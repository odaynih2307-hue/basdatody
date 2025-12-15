@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Daftar Penerimaan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('penerimaan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Penerimaan
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>ID Pengadaan</th>
                    <th>User</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penerimaan as $item)
                <tr>
                    <td>{{ $item->id_penerimaan }}</td>
                    <td>{{ $item->created_at ?? $item->time_stamp ?? '-' }}</td>

                    <td>
                        @if($item->status == 'S')
                            <span class="badge bg-info">Selesai</span>
                        @elseif($item->status == 'A')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>

                    <td>{{ $item->id_pengadaan }}</td>
                    <td>{{ $item->username ?? '-' }}</td>

                    <td>
                        <div class="btn-group">
                            <a href="{{ route('penerimaan.detail', $item->id_penerimaan) }}" class="btn btn-sm btn-warning">Detail</a>
                            
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-muted">Belum ada penerimaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
