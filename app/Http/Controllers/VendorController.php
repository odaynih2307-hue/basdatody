<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        // Ambil nilai filter dari URL, default = semua
        $status = $request->get('status', 'semua');

        // Filtering menggunakan RAW SQL
        if ($status == 'aktif') {
            $vendor = DB::select("SELECT * FROM v_vendor_semua WHERE status = 'A'");
        } elseif ($status == 'nonaktif') {
            $vendor = DB::select("SELECT * FROM v_vendor_semua WHERE status = 'N'");
        } else {
            // tampilkan semua barang
            $vendor = DB::select("SELECT * FROM v_vendor_semua");
        }

        // Kirim data ke view
        return view('vendor.index', compact('vendor', 'status'));
    }

    public function create()
{
    return view('vendor.create');
}

public function store(Request $request)
{
    DB::insert("
        INSERT INTO Vendor (nama_vendor, badan_hukum, status)
        VALUES (?, ?, ?)
    ", [
        $request->nama_vendor,
        $request->badan_hukum,
        $request->status
    ]);

    return redirect('/vendor')->with('success', 'Vendor berhasil ditambahkan');
}

public function edit($id)
{
    $vendor = DB::select("SELECT * FROM Vendor WHERE id_vendor = ?", [$id]);

    return view('vendor.edit', ['vendor' => $vendor[0]]);
}

public function update(Request $request, $id)
{
    DB::update("
        UPDATE Vendor
        SET nama_vendor = ?, badan_hukum = ?, status = ?
        WHERE id_vendor = ?
    ", [
        $request->nama_vendor,
        $request->badan_hukum,
        $request->status,
        $id
    ]);

    return redirect('/vendor')->with('success', 'Vendor berhasil diperbarui');
}

public function delete($id)
{
    DB::delete("DELETE FROM Vendor WHERE id_vendor = ?", [$id]);

    return redirect('/vendor')->with('success', 'Vendor berhasil dihapus');
}


}
