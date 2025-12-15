<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MarginPenjualan;

class MarginPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil nilai filter dari URL, default = semua
        $status = $request->get('status', 'semua');

        // Filtering menggunakan RAW SQL
        if ($status == 'aktif') {
            $margin = DB::select("SELECT * FROM v_margin_penjualan_semua WHERE status = 1");
        } elseif ($status == 'nonaktif') {
            $margin = DB::select("SELECT * FROM v_margin_penjualan_semua WHERE status = 0");
        } else {
            // tampilkan semua barang
            $margin = DB::select("SELECT * FROM v_margin_penjualan_semua");
        }

        // Kirim data ke view
        return view('margin-penjualan.index', compact('margin', 'status'));
    }

    public function create()
{
    return view('margin-penjualan.create');
}

public function store(Request $request)
{
    DB::table('margin_penjualan')->insert([
        'persen' => $request->persen,
        'status' => $request->status,
        'iduser' => $request->iduser,
    ]);

    return redirect('margin-penjualan')->with('success', 'Berhasil ditambahkan!');
}

public function edit($id)
{
    $margin = DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->first();
    return view('margin-penjualan.edit', compact('margin'));
}

public function update(Request $request, $id)
{
    DB::table('margin_penjualan')
        ->where('idmargin_penjualan', $id)
        ->update([
            'persen' => $request->persen,
            'status' => $request->status,
            'iduser' => $request->iduser,
        ]);

    return redirect('margin-penjualan')->with('success', 'Berhasil diupdate!');
}

public function delete($id)
{
    DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->delete();

    return redirect('margin-penjualan')->with('success', 'Berhasil dihapus!');
}


}
