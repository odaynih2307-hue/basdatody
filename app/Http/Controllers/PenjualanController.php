<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    /**
     * Index - daftar penjualan
     */
    public function index()
    {
        $penjualan = DB::select("
            SELECT pj.*, u.username, m.persen AS margin_persen
            FROM penjualan pj
            LEFT JOIN user u ON u.iduser = pj.iduser
            LEFT JOIN margin_penjualan m ON m.idmargin_penjualan = pj.idmargin_penjualan
            ORDER BY pj.created_at DESC
        ");

        return view('penjualan.index', compact('penjualan'));
    }

    /**
     * Create - Form tambah penjualan
     */
    public function create()
    {
        // Ambil barang + stok realtime dari kartu stok
        $barang = DB::select("
            SELECT
                b.id_barang,
                b.nama_barang,
                b.harga,

                COALESCE((
                    SELECT SUM(ks.masuk) - SUM(ks.keluar)
                    FROM kartu_stok ks
                    WHERE ks.id_barang = b.id_barang
                ), 0) AS stok

            FROM Barang b
            WHERE b.status = 1
        ");

        // ambil margin aktif
        $margin = DB::selectOne("
            SELECT * FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        if (!$margin) {
            $margin = (object)[
                'idmargin_penjualan' => null,
                'persen' => 0
            ];
        }

        return view('penjualan.create', compact('barang', 'margin'));
    }

    /**
     * Store penjualan (header + detail)
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|array|min:1',
            'jumlah' => 'required|array|min:1',
        ]);

        $iduser = session('iduser') ?? 1;

        // margin aktif
        $marginRow = DB::selectOne("
            SELECT * FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        $margin_pct = $marginRow->persen ?? 0;
        $margin_id  = $marginRow->idmargin_penjualan ?? null;

        DB::beginTransaction();
        try {
            $sub_total_all = 0;
            $items = [];

            foreach ($request->id_barang as $i => $id_barang) {
                $qty = (int)$request->jumlah[$i];

                // Cek stok aktual
                $stok = DB::selectOne("
                    SELECT COALESCE(SUM(masuk) - SUM(keluar), 0) AS stok
                    FROM kartu_stok
                    WHERE id_barang = ?
                ", [$id_barang]);

                if ($qty > $stok->stok) {
                    throw new \Exception("Stok tidak cukup untuk barang ID $id_barang");
                }

                // Ambil harga modal barang
                $harga_modal = DB::table('Barang')->where('id_barang', $id_barang)->value('harga');

                $harga_jual = round($harga_modal + ($harga_modal * ($margin_pct / 100)));

                $sub_item = $harga_jual * $qty;
                $sub_total_all += $sub_item;

                $items[] = [
                    'id_barang'    => $id_barang,
                    'jumlah'       => $qty,
                    'harga_satuan' => $harga_jual,
                    'sub_total'    => $sub_item
                ];
            }

            // hitung total + ppn 11%
            $ppn_pct   = 11;
            $ppn_amount = round($sub_total_all * ($ppn_pct / 100));
            $total_nilai = $sub_total_all + $ppn_amount;





            
            // insert header
            $id_penjualan = DB::table('penjualan')->insertGetId([
                'sub_totalnilai' => $sub_total_all,
                'ppn' => $ppn_pct,
                'total_nilai' => $total_nilai,
                'iduser' => $iduser,
                'idmargin_penjualan' => $margin_id
            ]);

            // insert detail + update kartu_stok by trigger
            foreach ($items as $it) {
                DB::table('detail_penjualan')->insert([
                    'harga_satuan' => $it['harga_satuan'],
                    'jumlah'       => $it['jumlah'],
                    'sub_total'    => $it['sub_total'],
                    'id_penjualan' => $id_penjualan,
                    'id_barang'    => $it['id_barang']
                ]);
            }

            DB::commit();
            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: '.$e->getMessage());
        }
    }

    /**
     * Show / detail penjualan
     */
    public function detail($id)
    {
        $penjualan = DB::selectOne("
            SELECT pj.*, u.username, m.persen AS margin_persen
            FROM penjualan pj
            LEFT JOIN user u ON u.iduser = pj.iduser
            LEFT JOIN margin_penjualan m ON m.idmargin_penjualan = pj.idmargin_penjualan
            WHERE pj.id_penjualan = ?
        ", [$id]);

        $detail = DB::select("
            SELECT dp.*, b.nama_barang
            FROM detail_penjualan dp
            LEFT JOIN Barang b ON b.id_barang = dp.id_barang
            WHERE dp.id_penjualan = ?
        ", [$id]);

        return view('penjualan.show', compact('penjualan', 'detail'));
    }

    /**
     * Delete penjualan
     */
    public function delete($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('detail_penjualan')->where('id_penjualan', $id)->delete();
            DB::table('penjualan')->where('id_penjualan', $id)->delete();
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan dihapus.');
    }
}
