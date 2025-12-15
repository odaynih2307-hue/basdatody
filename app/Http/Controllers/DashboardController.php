<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Cek apakah sudah login
        if (!session('logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil total data dari masing-masing tabel master
        $totalBarang = DB::table('Barang')->count();
        $totalUser = DB::table('User')->count();
        $totalRole = DB::table('Role')->count();
        $totalSatuan = DB::table('Satuan')->count();
        $totalVendor = DB::table('Vendor')->count();
        $totalMargin = DB::table('margin_penjualan')->count();
        $totalKartuStok = DB::table('kartu_stok')->count(); // ← FIXED (tambah ;)

        return view('dashboard.index', compact(
            'totalBarang',
            'totalUser',
            'totalRole',
            'totalSatuan',
            'totalVendor',
            'totalMargin',
            'totalKartuStok' // ← FIXED (koma sudah benar)
        ));
    }
}
