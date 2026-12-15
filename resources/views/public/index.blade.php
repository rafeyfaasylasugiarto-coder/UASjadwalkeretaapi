<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kereta Api - Rafeyfa Asyla</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .wave-banner {
            width: 100%;
            height: 120px;
            background: linear-gradient(135deg, #bae6fd 0%, #93c5fd 45%, #c4b5fd 100%);
            clip-path: ellipse(78% 100% at 50% 0%);
        }
        .profile-wrap {
            max-width: 780px;
            margin: 1.5rem auto 3rem auto;
            padding: 0 1rem;
        }
        .profile-avatar {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            border: 4px solid #ffffff;
            background: linear-gradient(135deg, #1d4ed8, #4f46e5);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.2rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .btn-detail-indigo {
            background-color: #4338ca;
            color: #ffffff;
            border: none;
            border-radius: 0.45rem;
            padding: 0.55rem 1.2rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-detail-indigo:hover {
            background-color: #3730a3;
            color: #ffffff;
        }
        .schedule-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .train-img {
            width: 96px;
            height: 64px;
            object-fit: cover;
            border-radius: 0.4rem;
        }
    </style>
</head>
<body>
    <div class="wave-banner"></div>

    <div class="profile-wrap">
        <div class="row align-items-center g-4 py-3">
            <div class="col-sm-auto d-flex justify-content-center">
                @if (file_exists(public_path('images/foto-rara.jpg')))
                    <img src="{{ asset('images/foto-rara.jpg') }}" alt="Rafeyfa Asyla" class="profile-avatar">
                @else
                    <div class="profile-avatar">RA</div>
                @endif
            </div>

            <div class="col-sm text-center text-sm-start">
                <h1 class="fw-bold mb-1" style="font-size: 2.35rem; color: #0f172a;">Rafeyfa Asyla</h1>
                <div class="mb-3" style="color: #6366f1; font-size: 1.05rem; font-weight: 500;">
                    NIM: 251011700425 • Sistem Informasi Jadwal Kereta Api
                </div>
                <div class="d-flex flex-wrap justify-content-center justify-content-sm-start gap-2">
                    <a href="#daftar-jadwal" class="btn-detail-indigo">
                        Lihat Jadwal →
                    </a>
                    @auth
                        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <hr class="my-5">

        <section id="daftar-jadwal" class="card schedule-card p-4 bg-white">
            <div class="row g-3 align-items-center justify-content-between mb-3">
                <div class="col-md-5">
                    <h4 class="fw-bold mb-0" style="color: #1e293b;">Jadwal Kereta Api</h4>
                    <small class="text-muted">Informasi keberangkatan & kedatangan kereta api</small>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('home') }}#daftar-jadwal" method="GET" class="d-flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Cari nama kereta atau stasiun..."
                        >
                        <button type="submit" class="btn btn-primary px-3">Cari</button>
                        @if ($search)
                            <a href="{{ route('home') }}#daftar-jadwal" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="55">No</th>
                            <th width="120">Gambar</th>
                            <th>Nama Kereta</th>
                            <th>Stasiun Asal</th>
                            <th>Stasiun Tujuan</th>
                            <th>Jam Keberangkatan</th>
                            <th>Jam Kedatangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwals as $index => $jadwal)
                            <tr>
                                <td class="fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        $imgPath = $jadwal->gambar_kereta && file_exists(public_path('storage/kereta/' . $jadwal->gambar_kereta))
                                            ? asset('storage/kereta/' . $jadwal->gambar_kereta)
                                            : 'https://placehold.co/180x120/1e293b/ffffff?text=' . urlencode($jadwal->nama_kereta);
                                    @endphp
                                    <img src="{{ $imgPath }}" alt="{{ $jadwal->nama_kereta }}" class="train-img border">
                                </td>
                                <td class="fw-semibold">{{ $jadwal->nama_kereta }}</td>
                                <td>{{ $jadwal->stasiun_asal }}</td>
                                <td>{{ $jadwal->stasiun_tujuan }}</td>
                                <td>{{ \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($jadwal->jam_kedatangan)->format('H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Data jadwal kereta api belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="text-center text-muted small mt-4">
            Rekayasa Web • Rafeyfa Asyla (251011700425)
        </footer>
    </div>
</body>
</html>