@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Daftar Penjualan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Penjualan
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
                    <th>Sub Total</th>
                    <th>PPN</th>
                    <th>Total Nilai</th>
                    <th>User</th>
                    <th>Margin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penjualan as $item)
                <tr>
                    <td>{{ $item->id_penjualan }}</td>
                    <td>{{ $item->created_at ?? '-' }}</td>

                    <td>Rp {{ number_format($item->sub_totalnilai, 0, ',', '.') }}</td>
                    <td>{{ $item->ppn }}%</td>
                    <td>Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>

                    <td>{{ $item->username ?? '-' }}</td>
                    <td>{{ $item->margin_persen ?? '-' }}%</td>

                    <td>
                        <div class="btn-group">
                            <a href="{{ route('penjualan.detail', $item->id_penjualan) }}" class="btn btn-sm btn-warning">Detail</a>
                        </div>
                    </td>

                </tr>
                @empty
                <tr><td colspan="8" class="text-muted">Belum ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
