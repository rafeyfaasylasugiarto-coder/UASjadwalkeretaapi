<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Kereta Api - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('jadwal.index') }}">Admin Jadwal Kereta</a>
            <a href="{{ route('jadwal.index') }}" class="btn btn-outline-light btn-sm">Kembali</a>
        </div>
    </nav>

    <main class="container my-4" style="max-width: 720px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h4 class="fw-bold text-primary mb-3">Edit Jadwal Kereta Api (#{{ $jadwal->id }})</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="gambar_kereta" class="form-label fw-semibold">Gambar Kereta</label>
                    @if ($jadwal->gambar_kereta && file_exists(public_path('storage/kereta/' . $jadwal->gambar_kereta)))
                        <div class="mb-2">
                            <img src="{{ asset('storage/kereta/' . $jadwal->gambar_kereta) }}" alt="{{ $jadwal->nama_kereta }}" style="width: 140px; height: 90px; object-fit: cover;" class="rounded border">
                        </div>
                    @endif
                    <input type="file" name="gambar_kereta" id="gambar_kereta" class="form-control @error('gambar_kereta') is-invalid @enderror" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</div>
                </div>

                <div class="mb-3">
                    <label for="nama_kereta" class="form-label fw-semibold">Nama Kereta <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kereta" id="nama_kereta" value="{{ old('nama_kereta', $jadwal->nama_kereta) }}" class="form-control @error('nama_kereta') is-invalid @enderror" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="stasiun_asal" class="form-label fw-semibold">Stasiun Asal <span class="text-danger">*</span></label>
                        <input type="text" name="stasiun_asal" id="stasiun_asal" value="{{ old('stasiun_asal', $jadwal->stasiun_asal) }}" class="form-control @error('stasiun_asal') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stasiun_tujuan" class="form-label fw-semibold">Stasiun Tujuan <span class="text-danger">*</span></label>
                        <input type="text" name="stasiun_tujuan" id="stasiun_tujuan" value="{{ old('stasiun_tujuan', $jadwal->stasiun_tujuan) }}" class="form-control @error('stasiun_tujuan') is-invalid @enderror" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="jam_keberangkatan" class="form-label fw-semibold">Jam Keberangkatan <span class="text-danger">*</span></label>
                        <input type="time" name="jam_keberangkatan" id="jam_keberangkatan" value="{{ old('jam_keberangkatan', \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i')) }}" class="form-control @error('jam_keberangkatan') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="jam_kedatangan" class="form-label fw-semibold">Jam Kedatangan <span class="text-danger">*</span></label>
                        <input type="time" name="jam_kedatangan" id="jam_kedatangan" value="{{ old('jam_kedatangan', \Carbon\Carbon::parse($jadwal->jam_kedatangan)->format('H:i')) }}" class="form-control @error('jam_kedatangan') is-invalid @enderror" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Perbarui Jadwal</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>