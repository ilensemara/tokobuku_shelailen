@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold">📚 Data Stok Toko Buku</h5>
            <a href="{{ route('buku.create') }}" class="btn btn-light btn-sm fw-bold shadow-sm">+ Tambah Buku Baru</a>
        </div>
        <div class="card-body p-4">
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th width="15%">Stok</th>
                            <th>Harga</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukus as $index => $buku)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-bold text-secondary">{{ $buku->judul_buku }}</td>
                            <td><span class="badge bg-secondary px-2 py-1">{{ $buku->kategori->nama_kategori ?? 'Umum' }}</span></td>
                            <td>{{ $buku->penulis }}</td>
                            <td>
                                @if($buku->stok <= 5)
                                    <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1">⚠️ {{ $buku->stok }} (Hampir Habis)</span>
                                @else
                                    <span class="badge bg-success-subtle text-success fw-bold px-2 py-1">✅ {{ $buku->stok }}</span>
                                @endif
                            </td>
                            <td class="fw-bold">Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm text-dark fw-bold">Edit</a>
                                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data buku. Silakan tambah data baru!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection