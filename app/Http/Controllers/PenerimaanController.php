<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    /**
     * Tampilkan daftar penerimaan
     */
    public function index()
    {
        $penerimaan = DB::select("
            SELECT pr.*, p.id_pengadaan, p.time_stamp as pengadaan_time, u.username
            FROM penerimaan pr
            LEFT JOIN pengadaan p ON p.id_pengadaan = pr.id_pengadaan
            LEFT JOIN user u ON u.iduser = pr.iduser
            ORDER BY pr.created_at DESC
        ");

        return view('penerimaan.index', compact('penerimaan'));
    }

    /**
     * Form pilih pengadaan untuk membuat penerimaan
     */
    public function create()
    {
        // Tampilkan hanya pengadaan yang belum selesai (status != 'S')
        $pengadaan = DB::select("SELECT * FROM pengadaan WHERE status != 'S' ORDER BY time_stamp DESC");

        return view('penerimaan.create', compact('pengadaan'));
    }

    /**
     * Load barang dari pengadaan yang dipilih, dan hitung sisa berdasarkan detail_penerimaan
     * (menghitung total diterima dengan join ke penerimaan -> detail_penerimaan)
     */
    public function loadBarang(Request $request)
    {
        $request->validate([
            'id_pengadaan' => 'required|numeric'
        ]);

        $id_pengadaan = $request->id_pengadaan;

        // Ambil header pengadaan
        $pengadaan = DB::selectOne("
            SELECT p.*, v.nama_vendor, u.username
            FROM pengadaan p
            LEFT JOIN vendor v ON p.id_vendor = v.id_vendor
            LEFT JOIN user u ON p.iduser = u.iduser
            WHERE p.id_pengadaan = ?
        ", [$id_pengadaan]);

        // Ambil tiap baris detail_pengadaan dan hitung total yang sudah diterima untuk baris itu
        $detail_rows = DB::select("
            SELECT dp.id_detail_pengadaan, dp.id_barang, dp.harga_satuan, dp.jumlah as jumlah_dipesan,
                   b.nama_barang
            FROM detail_pengadaan dp
            LEFT JOIN barang b ON b.id_barang = dp.id_barang
            WHERE dp.id_pengadaan = ?
        ", [$id_pengadaan]);

        // Untuk tiap baris hitung total diterima (dari detail_penerimaan JOIN penerimaan filter id_pengadaan)
        $detail = [];
        foreach ($detail_rows as $row) {
            $total_diterima = DB::table('detail_penerimaan as dpr')
                ->join('penerimaan as pr', 'pr.id_penerimaan', '=', 'dpr.id_penerimaan')
                ->where('pr.id_pengadaan', $id_pengadaan)
                ->where('dpr.id_barang', $row->id_barang)
                ->sum('dpr.jumlah_terima');

            $sisa = (int)$row->jumlah_dipesan - (int)$total_diterima;
            if ($sisa < 0) $sisa = 0;

            $detail[] = (object) [
                'id_detail_pengadaan' => $row->id_detail_pengadaan,
                'id_barang' => $row->id_barang,
                'nama_barang' => $row->nama_barang,
                'harga_satuan' => $row->harga_satuan,
                'jumlah_dipesan' => (int)$row->jumlah_dipesan,
                'total_diterima' => (int)$total_diterima,
                'sisa' => (int)$sisa,
            ];
        }

        return view('penerimaan.detail', [
            'pengadaan' => $pengadaan,
            'detail' => $detail
        ]);
    }

    /**
     * Simpan penerimaan (header + detail). Menggunakan nama kolom sesuai SQL yang kamu upload:
     * detail_penerimaan: jumlah_terima, harga_satuan_terima, sub_total_terima, id_penerimaan, id_barang
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pengadaan' => 'required|numeric',
            'id_barang' => 'required|array',
            'id_barang.*' => 'required|numeric',
            'jumlah_terima' => 'required|array',
            'jumlah_terima.*' => 'nullable|numeric|min:0'
        ]);

        $id_pengadaan = $request->id_pengadaan;
        $iduser = session('iduser') ?? 1; // fallback jika belum ada session

        DB::beginTransaction();
        try {
            // Insert header penerimaan (status S = selesai untuk penerimaan ini)
            $id_penerimaan = DB::table('penerimaan')->insertGetId([
                'status' => 'S',
                'id_pengadaan' => $id_pengadaan,
                'iduser' => $iduser,
                'created_at' => now()
            ]);

            // Insert setiap detail yang jumlah_terima > 0
            $total_terima = 0;
            foreach ($request->id_barang as $i => $id_barang) {
                $jumlah = isset($request->jumlah_terima[$i]) ? (int)$request->jumlah_terima[$i] : 0;
                if ($jumlah <= 0) continue;

                // Ambil harga satuan dari detail_pengadaan (harga_satuan)
                $harga_satuan = DB::table('detail_pengadaan')
                    ->where('id_pengadaan', $id_pengadaan)
                    ->where('id_barang', $id_barang)
                    ->value('harga_satuan');

                $sub_total = (int)$harga_satuan * $jumlah;

                DB::table('detail_penerimaan')->insert([
                    'jumlah_terima' => $jumlah,
                    'harga_satuan_terima' => $harga_satuan,
                    'sub_total_terima' => $sub_total,
                    'id_penerimaan' => $id_penerimaan,
                    'id_barang' => $id_barang
                ]);

                $total_terima += $sub_total;
            }

            // Setelah insert, cek apakah masih ada sisa di pengadaan
            $rows = DB::table('detail_pengadaan')
                ->where('id_pengadaan', $id_pengadaan)
                ->get();

            $total_sisa = 0;
            foreach ($rows as $r) {
                $total_diterima = DB::table('detail_penerimaan as dpr')
                    ->join('penerimaan as pr', 'pr.id_penerimaan', '=', 'dpr.id_penerimaan')
                    ->where('pr.id_pengadaan', $id_pengadaan)
                    ->where('dpr.id_barang', $r->id_barang)
                    ->sum('dpr.jumlah_terima');

                $sisa = (int)$r->jumlah - (int)$total_diterima;
                if ($sisa > 0) $total_sisa += $sisa;
            }

            if ($total_sisa == 0) {
                // Semua barang sudah diterima -> set pengadaan status S (Selesai)
                DB::table('pengadaan')
                    ->where('id_pengadaan', $id_pengadaan)
                    ->update(['status' => 'S']);
            } else {
                // Masih sisa -> set pengadaan tetap proses 'P' (jika kamu gunakan 'P' untuk proses)
                DB::table('pengadaan')
                    ->where('id_pengadaan', $id_pengadaan)
                    ->update(['status' => 'P']);
            }

            DB::commit();
            return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan penerimaan: ' . $e->getMessage());
        }
    }

    /**
     * Lihat detail penerimaan (header + detail)
     */
    public function detail($id)
    {
        $penerimaan = DB::selectOne("
            SELECT pr.*, p.time_stamp as pengadaan_time, u.username, p.id_pengadaan
            FROM penerimaan pr
            LEFT JOIN pengadaan p ON p.id_pengadaan = pr.id_pengadaan
            LEFT JOIN user u ON u.iduser = pr.iduser
            WHERE pr.id_penerimaan = ?
        ", [$id]);

        $detail = DB::select("
            SELECT dpr.*, b.nama_barang
            FROM detail_penerimaan dpr
            LEFT JOIN barang b ON b.id_barang = dpr.id_barang
            WHERE dpr.id_penerimaan = ?
        ", [$id]);

        return view('penerimaan.show', compact('penerimaan', 'detail'));
    }

    
}
