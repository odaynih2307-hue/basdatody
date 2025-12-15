<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaan = DB::select('
            SELECT p.*, v.nama_vendor, u.username
            FROM pengadaan p
            LEFT JOIN vendor v ON v.id_vendor = p.id_vendor
            LEFT JOIN user u ON u.iduser = p.iduser
        ');

        return view('pengadaan.index', compact('pengadaan'));
    }

    public function create()
    {
        $vendor = DB::select("SELECT * FROM Vendor WHERE status = 'A'");
        $barang = DB::select("SELECT * FROM Barang WHERE status = 1");

        return view('pengadaan.create', compact('vendor', 'barang'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            // Insert ke pengadaan
            $id_pengadaan = DB::table('pengadaan')->insertGetId([
                'status'     => 'P', // P = Proses
                'total_nilai'=> 0,
                'subtotal_nilai' => 0,
                'ppn'        => 0,
                'id_vendor'  => $request->id_vendor,
                'iduser'     => session('iduser') ?? 1, // fallback
            ]);

            $subtotal = 0;

            // Insert detail barang
            foreach ($request->id_barang as $i => $id_barang) {
                $jumlah = $request->jumlah[$i];

                $harga = DB::table('barang')->where('id_barang', $id_barang)->value('harga');
                $sub = $harga * $jumlah;

                $subtotal += $sub;

                DB::table('detail_pengadaan')->insert([
                    'id_pengadaan' => $id_pengadaan,
                    'id_barang'    => $id_barang,
                    'harga_satuan' => $harga,
                    'jumlah'       => $jumlah,
                    'sub_total'    => $sub
                ]);
            }

            // Update total setelah perhitungan
            DB::table('pengadaan')->where('id_pengadaan', $id_pengadaan)->update([
                'subtotal_nilai' => $subtotal,
                'ppn'            => $subtotal * 0.11,
                'total_nilai'    => $subtotal + ($subtotal * 0.11)
            ]);

            DB::commit();
            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    public function detail($id)
{
    // Ambil header pengadaan
    $pengadaan = DB::table('pengadaan')
        ->leftJoin('vendor', 'vendor.id_vendor', '=', 'pengadaan.id_vendor')
        ->leftJoin('user', 'user.iduser', '=', 'pengadaan.iduser')
        ->select(
            'pengadaan.*',
            'vendor.nama_vendor',
            'user.username'
        )
        ->where('id_pengadaan', $id)
        ->first();

    // Ambil detail pengadaan (barang)
    $detail = DB::table('detail_pengadaan')
        ->leftJoin('barang', 'barang.id_barang', '=', 'detail_pengadaan.id_barang')
        ->leftJoin('satuan', 'satuan.id_satuan', '=', 'barang.id_satuan')
        ->select(
            'detail_pengadaan.*',
            'barang.nama_barang',
            'barang.harga',
            'satuan.nama_satuan'
        )
        ->where('detail_pengadaan.id_pengadaan', $id)
        ->get();

    return view('pengadaan.detail', compact('pengadaan', 'detail'));
}


}
