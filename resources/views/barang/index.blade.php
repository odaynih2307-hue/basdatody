@extends('layouts.app')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header mb-3">
    <h1 class="page-title">Daftar Barang</h1>
</div>

{{-- FLASH MESSAGE --}}
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow-sm p-3 rounded-3">

    {{-- FILTER + TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between mb-3">

        {{-- TOMBOL TAMBAH --}}
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Barang
        </a>

        {{-- FILTER STATUS --}}
        <form method="GET" action="{{ url('barang') }}">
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

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="150px">Aksi</th>
                </tr> 
            </thead>

            <tbody>
                @forelse($barang as $item)
                <tr>
                    <td>{{ $item->id_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->id_satuan }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>

                    <td>
                        @if($item->status == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>

                    <td>
                        <div class="btn-group">
                            <a href="{{ route('barang.edit', $item->id_barang) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <a href="{{ route('barang.delete', $item->id_barang) }}"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                Hapus
                            </a>
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7">
                        <div class="text-muted">Tidak ada data barang.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
