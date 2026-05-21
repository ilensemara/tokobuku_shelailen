<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - {{ config('app.name', 'Toko Buku') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .card-feature {
            transition: transform 0.3s;
            border: none;
        }
        .card-feature:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                    <span class="badge bg-info text-dark fw-bold px-3 py-2 rounded-pill mb-3">ATS Pemrograman Web 2</span>
                    <h1 class="display-4 fw-bold mb-3">Aplikasi Manajemen<br><span class="text-info">Stok Toko Buku</span></h1>
                    <p class="lead opacity-75 mb-4">Sistem informasi berbasis Laravel untuk mempermudah pengelolaan data buku, pencatatan kategori, dan monitoring jumlah stok secara real-time.</p>
                    
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn-info btn-lg fw-bold px-4 shadow">Masuk ke Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-info btn-lg fw-bold px-4 shadow">Masuk / Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Daftar Akun</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="card card-feature bg-white text-dark p-4 shadow rounded-4 h-100">
                                <div class="fs-1 mb-2">📚</div>
                                <h5 class="fw-bold">Manajemen CRUD</h5>
                                <p class="text-muted small mb-0">Tambah, lihat, ubah, dan hapus data buku dengan validasi yang aman.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card card-feature bg-white text-dark p-4 shadow rounded-4 h-100">
                                <div class="fs-1 mb-2">📊</div>
                                <h5 class="fw-bold">Monitoring Stok</h5>
                                <p class="text-muted small mb-0">Dilengkapi indikator warna otomatis jika stok buku menipis atau habis.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card card-feature bg-white text-dark p-4 shadow rounded-4 h-100">
                                <div class="fs-1 mb-2">🏷️</div>
                                <h5 class="fw-bold">Relasi Kategori</h5>
                                <p class="text-muted small mb-0">Tabel buku terhubung otomatis dengan tabel kategori buku menggunakan Eloquent.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card card-feature bg-white text-dark p-4 shadow rounded-4 h-100">
                                <div class="fs-1 mb-2">🔐</div>
                                <h5 class="fw-bold">Sistem Autentikasi</h5>
                                <p class="text-muted small mb-0">Akses data dilindungi sistem Login dan Register pengguna yang aman.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5 pt-4 border-top border-light border-opacity-25">
                <div class="col text-center text-lg-start opacity-50 small">
                    © 2026 Toko Buku Proyek ATS. Created by Shela Ilen.
                </div>
            </div>
        </div>
    </div>

</body>
</html>