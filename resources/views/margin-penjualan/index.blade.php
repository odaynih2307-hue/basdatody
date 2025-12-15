@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Daftar Margin Penjualan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">

    {{-- FILTER STATUS --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ url('margin-penjualan/create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Margin Penjualan
        </a>

        <form method="GET" action="{{ url('margin-penjualan') }}">
            <div class="input-group">
                <label class="input-group-text">Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="semua" {{ request('status')=='semua'?'selected':'' }}>Semua</option>
                    <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>Tidak Aktif</option>
                </select>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID Margin</th>
                    <th>Persen</th>
                    <th>Status</th>
                    <th>ID User</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($margin as $m)
                <tr>
                    <td>{{ $m->idmargin_penjualan }}</td>
                    <td>{{ $m->persen }}%</td>
                    <td>
                        @if($m->status == 1)
                        <span class="badge bg-success">Aktif</span>
                        @else
                        <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>{{ $m->iduser }}</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ url('margin-penjualan/edit/'.$m->idmargin_penjualan) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ url('margin-penjualan/delete/'.$m->idmargin_penjualan) }}" class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
