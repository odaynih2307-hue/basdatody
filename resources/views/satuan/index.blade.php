@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Daftar Satuan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">

    {{-- FILTER STATUS --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ url('satuan/create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Satuan
        </a>

        <form method="GET" action="{{ url('satuan') }}">
            <div class="input-group">
                <label class="input-group-text">Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID Satuan</th>
                    <th>Nama Satuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($satuan as $s)
                <tr>
                    <td>{{ $s->id_satuan }}</td>
                    <td>{{ $s->nama_satuan }}</td>
                    <td>
                        @if($s->status == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ url('satuan/edit/'.$s->id_satuan) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ url('satuan/delete/'.$s->id_satuan) }}" class="btn btn-sm btn-danger">Hapus</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
