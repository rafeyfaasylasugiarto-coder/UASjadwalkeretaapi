<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jadwal Kereta Api</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background:
                linear-gradient(rgba(186, 230, 253, 0.45), rgba(224, 242, 254, 0.55)),
                url('https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .campus-login-card {
            width: 100%;
            max-width: 430px;
            background-color: #ffffff;
            border-radius: 0.45rem;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.22);
            padding: 2.25rem 2.25rem 1.75rem 2.25rem;
        }
        .btn-campus-blue {
            background-color: #0d6efd;
            border-color: #0d6efd;
            font-weight: 500;
            padding: 0.55rem 1rem;
        }
    </style>
</head>
<body>
    <div class="campus-login-card">
        <h2 class="text-center fw-normal mb-4" style="color: #0d6efd; font-size: 2rem;">Login</h2>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label mb-1" style="color: #334155;">Username</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    value="{{ old('username') }}"
                    class="form-control @error('username') is-invalid @enderror"
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label mb-1" style="color: #334155;">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-campus-blue w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-4 pt-2" style="color: #475569; font-size: 0.85rem;">
            <div>Rekayasa Web | SI UNPAM • Rafeyfa Asyla (251011700425)</div>
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-block mt-1" style="color: #0d6efd;">
                ← Kembali ke Halaman Awal
            </a>
        </div>
    </div>
</body>
</html>