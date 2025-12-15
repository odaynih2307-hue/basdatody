@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Tambah Pengadaan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">

    <form action="{{ url('pengadaan/store') }}" method="POST">
        @csrf

        {{-- VENDOR --}}
        <div class="mb-3">
            <label class="form-label">Vendor</label>
            <select name="id_vendor" class="form-select" required>
                <option value="">-- Pilih Vendor --</option>
                @foreach($vendor as $v)
                <option value="{{ $v->id_vendor }}">{{ $v->nama_vendor }}</option>
                @endforeach
            </select>
        </div>

        <hr>

        {{-- BARANG DINAMIS --}}
        <h5>Daftar Barang</h5>

        <table class="table table-bordered" id="tblBarang">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th width="150px">Jumlah</th>
                    <th width="50px"></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <select name="id_barang[]" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                            <option value="{{ $b->id_barang }}">{{ $b->nama_barang }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="jumlah[]" class="form-control" required>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm btn-remove">x</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <button type="button" id="btnAdd" class="btn btn-secondary mb-3">+ Tambah Barang</button>

        <hr>

        <button type="submit" class="btn btn-primary w-100">Simpan Pengadaan</button>

    </form>

</div>

<script>
// Tambah baris barang
document.getElementById('btnAdd').addEventListener('click', function() {
    let row = `
    <tr>
        <td>
            <select name="id_barang[]" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                <option value="{{ $b->id_barang }}">{{ $b->nama_barang }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="jumlah[]" class="form-control" required></td>
        <td><button type="button" class="btn btn-danger btn-sm btn-remove">x</button></td>
    </tr>
    `;
    document.querySelector("#tblBarang tbody").insertAdjacentHTML('beforeend', row);
});

// Hapus baris
document.addEventListener('click', function(e) {
    if(e.target.classList.contains('btn-remove')) {
        e.target.closest('tr').remove();
    }
});
</script>

@endsection
