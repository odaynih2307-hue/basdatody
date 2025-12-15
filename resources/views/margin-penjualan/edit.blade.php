@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Edit Margin Penjualan</h1>
</div>

<div class="card shadow-sm p-4 rounded-3">

    <form method="POST" action="{{ url('margin-penjualan/update/'.$margin->idmargin_penjualan) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Persen Margin (%)</label>
            <input type="number" name="persen" class="form-control" value="{{ $margin->persen }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ $margin->status==1?'selected':'' }}>Aktif</option>
                <option value="0" {{ $margin->status==0?'selected':'' }}>Tidak Aktif</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">ID User</label>
            <input type="number" name="iduser" class="form-control" value="{{ $margin->iduser }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ url('margin-penjualan') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>
@endsection
