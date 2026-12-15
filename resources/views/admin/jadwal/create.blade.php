<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Kereta Api</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            color: #1e293b;
            margin: 0;
        }
        .layout-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 235px;
            background-color: #24293e;
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.1rem 1.25rem;
            font-weight: 700;
            font-size: 1.05rem;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-section {
            padding: 0.9rem 1.25rem 0.35rem 1.25rem;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            font-weight: 600;
        }
        .sidebar-link {
            display: block;
            padding: 0.6rem 1.25rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.92rem;
        }
        .sidebar-link:hover,
        .sidebar-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.7rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .main-panel {
            padding: 1.5rem;
            flex: 1;
        }
        .panel-card {
            background-color: #ffffff;
            border-radius: 0.4rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            padding: 1.5rem;
            max-width: 760px;
        }
        .app-footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 0.85rem 1.5rem;
            font-size: 0.85rem;
            color: #64748b;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        @media (max-width: 768px) {
            .layout-wrapper {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="layout-wrapper">
        <aside class="sidebar">
            <div class="sidebar-brand">
                JADWAL KAI &bull; SI
            </div>

            <div class="sidebar-section">Menu</div>
            <a href="{{ route('jadwal.index') }}" class="sidebar-link">
                Data Jadwal Kereta
            </a>
            <a href="{{ route('jadwal.create') }}" class="sidebar-link active">
                Tambah Jadwal
            </a>
            <a href="{{ route('jadwal.export.pdf') }}" class="sidebar-link">
                Export PDF
            </a>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                Halaman Awal
            </a>

            <div class="mt-auto p-3 border-top border-secondary border-opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="content-area">
            <header class="topbar">
                <span class="small text-muted">Form Input Jadwal Kereta Api</span>
                <div class="d-flex align-items-center gap-2">
                    @if (file_exists(public_path('images/foto-rara.jpg')))
                        <img src="{{ asset('images/foto-rara.jpg') }}" alt="Rafeyfa Asyla" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                    @endif
                    <span class="small fw-semibold text-dark">{{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="main-panel">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h4 class="fw-bold text-uppercase mb-0" style="font-size: 1.15rem; color: #334155;">
                        Tambah Jadwal Kereta Api
                    </h4>
                    <div class="small text-muted">
                        Home &gt; <a href="{{ route('jadwal.index') }}" class="text-decoration-none">Data Jadwal Kereta</a> &gt; Tambah
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="panel-card">
                    <form action="{{ route('jadwal.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_kereta" class="form-label fw-semibold">Nama Kereta</label>
                            <input
                                type="text"
                                name="nama_kereta"
                                id="nama_kereta"
                                value="{{ old('nama_kereta') }}"
                                class="form-control @error('nama_kereta') is-invalid @enderror"
                                placeholder="Contoh: Argo Bromo Anggrek"
                                required
                            >
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="stasiun_asal" class="form-label fw-semibold">Stasiun Asal</label>
                                <input
                                    type="text"
                                    name="stasiun_asal"
                                    id="stasiun_asal"
                                    value="{{ old('stasiun_asal') }}"
                                    class="form-control @error('stasiun_asal') is-invalid @enderror"
                                    placeholder="Contoh: Gambir"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="stasiun_tujuan" class="form-label fw-semibold">Stasiun Tujuan</label>
                                <input
                                    type="text"
                                    name="stasiun_tujuan"
                                    id="stasiun_tujuan"
                                    value="{{ old('stasiun_tujuan') }}"
                                    class="form-control @error('stasiun_tujuan') is-invalid @enderror"
                                    placeholder="Contoh: Surabaya Pasarturi"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="jam_keberangkatan" class="form-label fw-semibold">Jam Keberangkatan</label>
                                <input
                                    type="time"
                                    name="jam_keberangkatan"
                                    id="jam_keberangkatan"
                                    value="{{ old('jam_keberangkatan') }}"
                                    class="form-control @error('jam_keberangkatan') is-invalid @enderror"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="jam_kedatangan" class="form-label fw-semibold">Jam Kedatangan</label>
                                <input
                                    type="time"
                                    name="jam_kedatangan"
                                    id="jam_kedatangan"
                                    value="{{ old('jam_kedatangan') }}"
                                    class="form-control @error('jam_kedatangan') is-invalid @enderror"
                                    required
                                >
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="gambar_kereta" class="form-label fw-semibold">Gambar Kereta (Opsional)</label>
                            <input
                                type="file"
                                name="gambar_kereta"
                                id="gambar_kereta"
                                accept="image/jpg,image/jpeg,image/png,image/webp"
                                class="form-control @error('gambar_kereta') is-invalid @enderror"
                            >
                            <div class="form-text">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Simpan</button>
                            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary px-3">Kembali</a>
                        </div>
                    </form>
                </div>
            </main>

            <footer class="app-footer">
                <div>{{ date('Y') }} &copy; Rekayasa Web &bull; Rafeyfa Asyla (251011700425)</div>
                <div>Universitas Pamulang</div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>