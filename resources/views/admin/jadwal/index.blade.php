<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Jadwal Kereta Api</title>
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
        .topbar-search {
            max-width: 280px;
            width: 100%;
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
        }
        .train-thumb {
            width: 86px;
            height: 58px;
            object-fit: cover;
            border-radius: 0.3rem;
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
                JADWAL KAI • SI
            </div>

            <div class="sidebar-section">Menu</div>
            <a href="{{ route('jadwal.index') }}" class="sidebar-link active">
                Data Jadwal Kereta
            </a>
            <a href="{{ route('jadwal.create') }}" class="sidebar-link">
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
                <form action="{{ route('jadwal.index') }}" method="GET" class="topbar-search d-flex gap-1">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="form-control form-control-sm"
                        placeholder="Search..."
                    >
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                    @if ($search)
                        <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    @endif
                </form>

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
                        Dashboard
                    </h4>
                    <div class="small text-muted">
                        Home > <a href="{{ route('jadwal.index') }}" class="text-decoration-none">Data Jadwal Kereta</a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="panel-card">
                    <h5 class="fw-semibold mb-3" style="color: #1e293b;">Data Jadwal Kereta Api</h5>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm px-3">
                            + Add Data
                        </a>
                        <a href="{{ route('jadwal.export.pdf') }}" class="btn btn-secondary btn-sm px-3">
                            PDF
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th width="55">No</th>
                                    <th width="105">Gambar</th>
                                    <th>Nama Kereta</th>
                                    <th>Stasiun Asal</th>
                                    <th>Stasiun Tujuan</th>
                                    <th>Jam Keberangkatan</th>
                                    <th>Jam Kedatangan</th>
                                    <th width="135">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jadwals as $index => $jadwal)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @php
                                                $imgSrc = $jadwal->gambar_kereta && file_exists(public_path('storage/kereta/' . $jadwal->gambar_kereta))
                                                    ? asset('storage/kereta/' . $jadwal->gambar_kereta)
                                                    : 'https://placehold.co/160x110/24293e/ffffff?text=Kereta';
                                            @endphp
                                            <img src="{{ $imgSrc }}" alt="{{ $jadwal->nama_kereta }}" class="train-thumb border">
                                        </td>
                                        <td class="fw-semibold">{{ $jadwal->nama_kereta }}</td>
                                        <td>{{ $jadwal->stasiun_asal }}</td>
                                        <td>{{ $jadwal->stasiun_tujuan }}</td>
                                        <td>{{ \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($jadwal->jam_kedatangan)->format('H:i') }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-success btn-sm py-0 px-2">
                                                    Edit
                                                </a>
                                                <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm py-0 px-2">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            Data jadwal kereta api belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>

            <footer class="app-footer">
                <div>{{ date('Y') }} © Rekayasa Web • Rafeyfa Asyla (251011700425)</div>
                <div>Universitas Pamulang</div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>