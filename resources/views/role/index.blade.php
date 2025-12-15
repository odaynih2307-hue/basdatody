@extends('layouts.app')

@section('content')

<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <h1 class="page-title">Daftar Role</h1>
    <a href="{{ url('role/create') }}" class="btn btn-primary">
        + Tambah Role
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm p-3 rounded-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th style="width: 120px;">ID Role</th>
                    <th>Nama Role</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($role as $r)
                <tr>
                    <td>{{ $r->idrole }}</td>
                    <td>{{ $r->nama_role }}</td>
                    <td>
                        <a href="{{ url('role/edit/'.$r->idrole) }}" class="btn btn-sm btn-warning me-1">
                            Edit
                        </a>
                        <a href="{{ url('role/delete/'.$r->idrole) }}" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Yakin ingin menghapus role ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-muted">Belum ada data role.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
