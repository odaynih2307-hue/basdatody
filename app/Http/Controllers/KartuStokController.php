<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        $kartustok = DB::select("
            SELECT 
                ks.idkartu_stok,
                ks.jenis_transaksi,
                ks.masuk,
                ks.keluar,
                ks.stock,
                ks.created_at,
                b.nama_barang
            FROM kartu_stok ks
            LEFT JOIN Barang b ON b.id_barang = ks.id_barang
            ORDER BY ks.idkartu_stok DESC
        ");

        return view('kartustok.index', compact('kartustok'));
    }
}
