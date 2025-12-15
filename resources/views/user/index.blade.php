@extends('layouts.app')

@section('content')

<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <h1 class="page-title">Daftar User</h1>
    <a href="{{ url('user/create') }}" class="btn btn-primary">
        + Tambah User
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
                    <th width="120">ID User</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>ID Role</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user as $u)
                <tr>
                    <td>{{ $u->iduser }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->password }}</td>
                    <td>{{ $u->idrole }}</td>
                    <td>
                        <a href="{{ url('user/edit/'.$u->iduser) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <a href="{{ url('user/delete/'.$u->iduser) }}" 
                           onclick="return confirm('Yakin ingin menghapus user ini?')"
                           class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-muted">Belum ada data user.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
