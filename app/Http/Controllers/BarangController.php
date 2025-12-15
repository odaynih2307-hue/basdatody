<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil nilai filter dari URL, default = semua
        $status = $request->get('status', 'semua');

        // Filtering menggunakan RAW SQL
        if ($status == 'aktif') {
            $barang = DB::select("SELECT * FROM v_barang_semua WHERE status = 1");
        } elseif ($status == 'nonaktif') {
            $barang = DB::select("SELECT * FROM v_barang_semua WHERE status = 0");
        } else {
            // tampilkan semua barang
            $barang = DB::select("SELECT * FROM v_barang_semua");
        }

        // Kirim data ke view
        return view('barang.index', compact('barang', 'status'));
    }

    public function create()
{
    $satuan = DB::table('Satuan')->get();
    return view('barang.create', compact('satuan'));
}

public function store(Request $request)
{
    $request->validate([
        'nama_barang' => 'required',
        'jenis' => 'required',
        'id_satuan' => 'required',
        'harga' => 'required|numeric',
        'status' => 'required'
    ]);

    DB::table('Barang')->insert([
        'nama_barang' => $request->nama_barang,
        'jenis' => $request->jenis,
        'id_satuan' => $request->id_satuan,
        'harga' => $request->harga,
        'status' => $request->status
    ]);

    return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
}

public function edit($id)
{
    $barang = DB::table('Barang')->where('id_barang', $id)->first();
    $satuan = DB::table('Satuan')->get();
    return view('barang.edit', compact('barang', 'satuan'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_barang' => 'required',
        'jenis' => 'required',
        'id_satuan' => 'required',
        'harga' => 'required|numeric',
        'status' => 'required'
    ]);

    DB::table('Barang')->where('id_barang', $id)->update([
        'nama_barang' => $request->nama_barang,
        'jenis' => $request->jenis,
        'id_satuan' => $request->id_satuan,
        'harga' => $request->harga,
        'status' => $request->status
    ]);

    return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
}

public function delete($id)
{
    DB::table('Barang')->where('id_barang', $id)->delete();
    return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
}

}
