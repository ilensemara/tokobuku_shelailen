@extends('layouts.app')

@section('content')
<style>
    .stat-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: none;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }
    .quick-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: 1px solid rgba(0,0,0,0.06);
    }
    .quick-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.06) !important;
        border-color: rgba(30, 60, 114, 0.15);
    }
    .status-pulse {
        display: inline-block;
        width: 10px;
        height: 10px;
        background-color: #198754;
        border-radius: 50%;
        margin-right: 8px;
        box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7);
        animation: pulse-green 1.6s infinite;
    }
    @keyframes pulse-green {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7);
        }
        70% {
            transform: scale(1);
            box-shadow: 0 0 0 6px rgba(25, 135, 84, 0);
        }
        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(25, 135, 84, 0);
        }
    }
</style>

<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-md-11 col-lg-10">
            
            <!-- Welcome Jumbotron -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 text-white overflow-hidden" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8 text-center text-md-start">
                            <span class="badge bg-info text-dark fw-bold px-3 py-2 rounded-pill mb-3 shadow-sm">Selamat Datang</span>
                            <h1 class="display-6 fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
                            <p class="lead opacity-85 mb-0 fs-6">Sistem manajemen terintegrasi untuk mempermudah monitoring, pencatatan kategori, dan pengelolaan stok buku secara real-time.</p>
                        </div>
                        <div class="col-md-4 text-center d-none d-md-block">
                            <div class="display-3">📚</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Warning Alert for Low Stock -->
            @if(isset($lowStockCount) && $lowStockCount > 0)
            <div class="alert alert-warning border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center justify-content-between" role="alert">
                <div class="d-flex align-items-center">
                    <span class="fs-3 me-3">⚠️</span>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Perhatian: Stok Buku Menipis!</h6>
                        <p class="mb-0 text-dark opacity-75 small">Terdapat <strong>{{ $lowStockCount }}</strong> buku dengan jumlah stok kritis (&le; 5 pcs). Silakan segera periksa dan restock.</p>
                    </div>
                </div>
                <a href="{{ route('buku.index') }}" class="btn btn-warning btn-sm fw-bold px-3 rounded-pill shadow-sm text-dark ms-3">Periksa Stok</a>
            </div>
            @endif

            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <!-- Total Koleksi Buku -->
                <div class="col-sm-6 col-md-3">
                    <div class="card stat-card shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 px-2 py-1 fs-4">📚</div>
                                <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Koleksi Buku</span>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1 text-dark">{{ $totalBuku ?? 0 }}</h3>
                                <p class="text-muted small mb-0" style="font-size: 0.8rem;">Buku Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Gudang -->
                <div class="col-sm-6 col-md-3">
                    <div class="card stat-card shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="bg-success bg-opacity-10 text-success rounded-3 px-2 py-1 fs-4">🔄</div>
                                <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Status Gudang</span>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1 text-success d-flex align-items-center" style="font-size: 1.5rem;">
                                    <span class="status-pulse"></span>Sinkron
                                </h3>
                                <p class="text-muted small mb-0" style="font-size: 0.8rem;">Terhubung &amp; Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Stok Fisik -->
                <div class="col-sm-6 col-md-3">
                    <div class="card stat-card shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-3 px-2 py-1 fs-4">📦</div>
                                <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Stok</span>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1 text-dark">{{ $totalStok ?? 0 }}</h3>
                                <p class="text-muted small mb-0" style="font-size: 0.8rem;">Pcs Buku Tersedia</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kategori Buku -->
                <div class="col-sm-6 col-md-3">
                    <div class="card stat-card shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="bg-info bg-opacity-10 text-info rounded-3 px-2 py-1 fs-4">🏷️</div>
                                <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Kategori</span>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1 text-dark">{{ $totalKategori ?? 0 }}</h3>
                                <p class="text-muted small mb-0" style="font-size: 0.8rem;">Klasifikasi Buku</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Access Menu -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-header bg-white py-3 fw-bold border-0 d-flex align-items-center">
                    <span class="fs-4 me-2">🚀</span> Akses Cepat Menu Utama
                </div>
                <div class="card-body px-4 pb-4 pt-1">
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <div class="card quick-card rounded-4 p-4 h-100 d-flex flex-column justify-content-between bg-light">
                                <div>
                                    <div class="fs-2 mb-3">📋</div>
                                    <h5 class="fw-bold text-dark">Lihat &amp; Kelola Buku</h5>
                                    <p class="text-muted small mb-4">Buka tabel utama untuk melihat daftar buku, memantau stok, mengedit informasi, atau menghapus data buku.</p>
                                </div>
                                <a href="{{ route('buku.index') }}" class="btn btn-primary w-100 py-2 fw-bold shadow-sm rounded-3">Buka Tabel Buku</a>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card quick-card rounded-4 p-4 h-100 d-flex flex-column justify-content-between bg-light">
                                <div>
                                    <div class="fs-2 mb-3">➕</div>
                                    <h5 class="fw-bold text-dark">Tambah Buku Baru</h5>
                                    <p class="text-muted small mb-4">Langsung buka formulir input untuk memasukkan data judul buku, kategori, nama penulis, harga, dan stok baru.</p>
                                </div>
                                <a href="{{ route('buku.create') }}" class="btn btn-success w-100 py-2 fw-bold shadow-sm rounded-3">+ Tambah Data</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection