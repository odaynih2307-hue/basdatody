@extends('layouts.app')

@section('content')    
<style>
    /* Gradient background */
    .dashboard-header {
        background: linear-gradient(135deg, #4f46e5, #3b82f6);
        border-radius: 12px;
        padding: 25px;
        color: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    /* Card style */
    .stat-card {
        border: none;
        border-radius: 16px;
        padding: 25px;
        transition: 0.3s;
        color: white;
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    }

    .stat-icon {
        font-size: 45px;
        margin-bottom: 10px;
        opacity: 0.85;
    }

    /* Colors */
    .bg-barang { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .bg-user { background: linear-gradient(135deg, #10b981, #059669); }
    .bg-role { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-satuan { background: linear-gradient(135deg, #0ea5e9, #0284c7); }
    .bg-vendor { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .bg-margin { background: linear-gradient(135deg, #6b7280, #4b5563); }

    /* Button custom */
    .btn-white {
        background: white;
        border-radius: 50px;
        padding: 6px 18px;
        font-weight: 600;
    }

    .btn-white:hover {
        background: #f3f4f6;
    }
</style>

<div class="dashboard-header mb-4">
    <h1 class="page-title mb-1 fw-bold">Dashboard Utama</h1>
    <p class="mb-0">Selamat datang di Sistem Basis Data UAS. Kelola data master Anda dengan tampilan baru yang lebih modern.</p>
</div>

<div class="row g-4">

    {{-- Barang --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-barang text-center">
            <i class="fa-solid fa-box stat-icon"></i>
            <h4 class="fw-bold mb-1">Barang</h4>
            <h2 class="fw-bold">{{ $totalBarang }}</h2>
            <a href="{{ route('barang.index') }}" class="btn btn-white mt-3">Lihat Barang</a>
        </div>
    </div>

    {{-- User --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-user text-center">
            <i class="fa-solid fa-users stat-icon"></i>
            <h4 class="fw-bold mb-1">User</h4>
            <h2 class="fw-bold">{{ $totalUser }}</h2>
            <a href="{{ route('user.index') }}" class="btn btn-white mt-3">Lihat User</a>
        </div>
    </div>

    {{-- Role --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-role text-center">
            <i class="fa-solid fa-user-shield stat-icon"></i>
            <h4 class="fw-bold mb-1">Role</h4>
            <h2 class="fw-bold">{{ $totalRole }}</h2>
            <a href="{{ route('role.index') }}" class="btn btn-white mt-3">Lihat Role</a>
        </div>
    </div>

    {{-- Satuan --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-satuan text-center">
            <i class="fa-solid fa-ruler-combined stat-icon"></i>
            <h4 class="fw-bold mb-1">Satuan</h4>
            <h2 class="fw-bold">{{ $totalSatuan }}</h2>
            <a href="{{ route('satuan.index') }}" class="btn btn-white mt-3">Lihat Satuan</a>
        </div>
    </div>

    {{-- Vendor --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-vendor text-center">
            <i class="fa-solid fa-truck stat-icon"></i>
            <h4 class="fw-bold mb-1">Vendor</h4>
            <h2 class="fw-bold">{{ $totalVendor }}</h2>
            <a href="{{ route('vendor.index') }}" class="btn btn-white mt-3">Lihat Vendor</a>
        </div>
    </div>

    {{-- Margin --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-margin text-center">
            <i class="fa-solid fa-percent stat-icon"></i>
            <h4 class="fw-bold mb-1">Margin Penjualan</h4>
            <h2 class="fw-bold">{{ $totalMargin }}</h2>
            <a href="{{ route('marginpenjualan.index') }}" class="btn btn-white mt-3">Lihat Margin</a>
        </div>
    </div>

    {{-- Kartu Stok --}}
    <div class="col-md-4 col-lg-4">
        <div class="stat-card bg-margin text-center">
            <i class="fa-solid fa-percent stat-icon"></i>
            <h4 class="fw-bold mb-1">Kartu Stok</h4>
            <h2 class="fw-bold">{{ $totalKartuStok }}</h2>
            <a href="{{ route('kartustok.index') }}" class="btn btn-white mt-3">Lihat Stok</a>
        </div>
    </div>

</div>

{{-- Footer --}}
<div class="mt-5 text-center text-muted small">
    © {{ date('Y') }} Aplikasi Master UTS — Dikelola oleh Ody Dzakwan Berwin
</div>
@endsection
   