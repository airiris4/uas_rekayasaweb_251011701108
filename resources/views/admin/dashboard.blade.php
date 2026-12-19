
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TalentaHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand fw-bold">
                TalentaHub - Admin
            </span>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container mt-4">

        <h3>Dashboard Admin</h3>

        <p class="text-muted">
            Selamat datang, {{ auth()->user()->name }}!
        </p>

        <!-- Statistik -->
        <div class="row g-3 mt-3">

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6>Total Pengguna</h6>
                        <h2>{{ $totalUser }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6>Total Perusahaan</h6>
                        <h2>{{ $totalPerusahaan }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6>Total Pelamar</h6>
                        <h2>{{ $totalPelamar }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6>Total Lowongan</h6>
                        <h2>{{ $totalLowongan }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6>Total Lamaran</h6>
                        <h2>{{ $totalLamaran }}</h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Menu Admin -->
        <div class="mt-4 mb-5">

            <h5 class="mb-3">Menu Administrator</h5>

            <a href="/admin/users" class="btn btn-primary me-2 mb-2">
                Lihat Data Pengguna
            </a>

            <a href="/admin/lowongan" class="btn btn-success me-2 mb-2">
                Lihat Data Lowongan
            </a>

            <a href="/admin/lamaran" class="btn btn-warning mb-2">
                Lihat Data Lamaran
            </a>

        </div>

    </div>

</body>
</html>
