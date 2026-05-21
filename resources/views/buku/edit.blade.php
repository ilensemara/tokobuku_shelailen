<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0 text-dark">📝 Edit Data Buku: {{ $buku->judul_buku }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" name="judul_buku" class="form-control" value="{{ $buku->judul_buku }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori Buku</label>
                                <select name="kategori_id" class="form-select" required>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id }}" {{ $buku->kategori_id == $kat->id ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Penulis / Pengarang</label>
                                <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Jumlah Stok</label>
                                    <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="{{ $buku->harga }}" min="0" required>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-warning px-4 text-dark fw-bold">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>