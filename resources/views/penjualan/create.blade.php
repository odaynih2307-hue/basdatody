@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <h1 class="page-title">Tambah Penjualan</h1>
</div>

<div class="card shadow-sm p-3 rounded-3">
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('penjualan.store') }}" method="POST" id="formPenjualan">
        @csrf

        <div class="mb-3">
            <label class="form-label">Margin Aktif</label>
            <input type="text" class="form-control" value="{{ $margin->persen ?? 0 }}%" disabled>
            <input type="hidden" id="margin_pct" value="{{ $margin->persen ?? 0 }}">
            <input type="hidden" name="idmargin_penjualan" value="{{ $margin->idmargin_penjualan ?? '' }}">
        </div>

        <hr>

        <h5>Daftar Barang</h5>

        <table class="table table-bordered" id="tblItems">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th width="100px">Stok</th> <!-- NEW -->
                    <th width="120px">Harga Modal</th>
                    <th width="120px">Harga Jual (inc. margin)</th>
                    <th width="100px">Jumlah</th>
                    <th width="120px">Subtotal</th>
                    <th width="50px"></th>
                </tr>
            </thead>
            <tbody>
                <tr class="row-item">
                    <td>
                        <select name="id_barang[]" class="form-select select-barang" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                            <option value="{{ $b->id_barang }}" 
                                data-harga="{{ $b->harga }}" 
                                data-stok="{{ $b->stok }}"> <!-- NEW -->
                                {{ $b->nama_barang }}
                            </option>
                            @endforeach
                        </select>
                    </td>

                    <td class="td-stok">0</td> <!-- NEW -->

                    <td class="td-harga-modal">Rp 0</td>
                    <td class="td-harga-jual">Rp 0</td>

                    <td>
                        <input type="number" name="jumlah[]" class="form-control input-qty"
                        min="1" value="1" required>
                    </td>

                    <td class="td-subtotal">Rp 0</td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm btn-remove">x</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <button type="button" id="btnAdd" class="btn btn-secondary mb-3">+ Tambah Barang</button>

        <hr>

        <div class="d-flex justify-content-end gap-3">
            <div class="text-end">
                <div>Subtotal: <strong id="sumSubtotal">Rp 0</strong></div>
                <div>PPN (11%): <strong id="sumPpn">Rp 0</strong></div>
                <div>Total: <strong id="sumTotal">Rp 0</strong></div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const margin = parseFloat(document.getElementById('margin_pct').value) || 0;
    const ppnPct = 11;

    function formatRupiah(n) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
    }

    function recalcRow(tr) {

        const select = tr.querySelector('.select-barang');

        const hargaModal = parseFloat(select.selectedOptions[0]?.dataset?.harga || 0);
        const stok = parseInt(select.selectedOptions[0]?.dataset?.stok || 0); // NEW

        const qty = parseInt(tr.querySelector('.input-qty').value || 0);

        // UPDATE: tampilkan stok
        tr.querySelector('.td-stok').textContent = stok; // NEW

        const hargaJual = Math.round(hargaModal + (hargaModal * (margin / 100)));
        const subtotal = hargaJual * qty;

        tr.querySelector('.td-harga-modal').textContent = formatRupiah(hargaModal);
        tr.querySelector('.td-harga-jual').textContent = formatRupiah(hargaJual);
        tr.querySelector('.td-subtotal').textContent = formatRupiah(subtotal);

        tr.dataset.subtotal = subtotal;
        return subtotal;
    }

    function recalcAll() {
        let sum = 0;
        document.querySelectorAll('#tblItems tbody tr.row-item').forEach(tr => {
            sum += recalcRow(tr);
        });
        const ppn = Math.round(sum * (ppnPct/100));
        const total = sum + ppn;

        document.getElementById('sumSubtotal').textContent = formatRupiah(sum);
        document.getElementById('sumPpn').textContent = formatRupiah(ppn);
        document.getElementById('sumTotal').textContent = formatRupiah(total);
    }

    // EVENTS
    document.getElementById('tblItems').addEventListener('change', function(e) {
        if (e.target.classList.contains('select-barang')) recalcAll();
    });

    document.getElementById('tblItems').addEventListener('input', function(e) {
        if (e.target.classList.contains('input-qty')) recalcAll();
    });

    // ADD ROW
    document.getElementById('btnAdd').addEventListener('click', function() {
        const template = document.querySelector('#tblItems tbody tr.row-item').outerHTML;
        document.querySelector('#tblItems tbody').insertAdjacentHTML('beforeend', template);
        recalcAll();
    });

    // REMOVE ROW
    document.getElementById('tblItems').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            const rows = document.querySelectorAll('#tblItems tbody tr.row-item');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                const tr = e.target.closest('tr');
                tr.querySelector('.select-barang').value = '';
                tr.querySelector('.input-qty').value = 1;
            }
            recalcAll();
        }
    });

    recalcAll();
});
</script>
@endsection
