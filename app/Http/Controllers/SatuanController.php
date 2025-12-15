<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    

    public function index(Request $request)
    {
        // Ambil nilai filter dari URL, default = semua
        $status = $request->get('status', 'semua');

        // Filtering menggunakan RAW SQL
        if ($status == 'aktif') {
            $satuan = DB::select("SELECT * FROM v_satuan_semua WHERE status = 1");
        } elseif ($status == 'nonaktif') {
            $satuan = DB::select("SELECT * FROM v_satuan_semua WHERE status = 0");
        } else {
            // tampilkan semua barang
            $satuan = DB::select("SELECT * FROM v_satuan_semua");
        }

        // Kirim data ke view
        return view('satuan.index', compact('satuan', 'status'));
    }

    public function create()
{
    return view('satuan.create');
}

public function store(Request $request)
{
    DB::insert("
        INSERT INTO Satuan (nama_satuan, status)
        VALUES (?, ?)
    ", [
        $request->nama_satuan,
        $request->status
    ]);

    return redirect('/satuan')->with('success', 'Data satuan berhasil ditambahkan');
}

public function edit($id)
{
    $satuan = DB::select("SELECT * FROM Satuan WHERE id_satuan = ?", [$id]);
    return view('satuan.edit', ['satuan' => $satuan[0]]);
}

public function update(Request $request, $id)
{
    DB::update("
        UPDATE Satuan
        SET nama_satuan = ?, status = ?
        WHERE id_satuan = ?
    ", [
        $request->nama_satuan,
        $request->status,
        $id
    ]);

    return redirect('/satuan')->with('success', 'Data satuan berhasil diperbarui');
}

public function delete($id)
{
    DB::delete("DELETE FROM Satuan WHERE id_satuan = ?", [$id]);

    return redirect('/satuan')->with('success', 'Data satuan berhasil dihapus');
}


}
