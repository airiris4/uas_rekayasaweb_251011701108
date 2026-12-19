<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TalentaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard">TalentaHub</a>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body p-4">

            <h2 class="text-primary fw-bold">Selamat Datang di TalentaHub!</h2>

            <p class="text-muted">
                Connecting Talent with Opportunity
            </p>

            <hr>

            <h5>Informasi Akun</h5>

            <p>
                <strong>Nama:</strong>
                {{ Auth::user()->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ Auth::user()->email }}
            </p>

            <p>
                <strong>Role:</strong>
                {{ ucfirst(Auth::user()->role) }}
            </p>

            @if (Auth::user()->role == 'admin')
                <div class="alert alert-primary">
                    Anda login sebagai Admin.
                </div>
            @elseif (Auth::user()->role == 'perusahaan')
                <div class="alert alert-success">
                    Anda login sebagai Perusahaan.
                    Silakan kelola lowongan pekerjaan Anda.
                </div>
            @else
                <div class="alert alert-info">
                    Anda login sebagai Pelamar.
                    Temukan lowongan pekerjaan dan kesempatan magang.
                </div>
            @endif
            <hr>
            <div class="mt-3">
                <a href="{{ url('/lowongan') }}" class="btn btn-primary">
                    Lihat Lowongan Pekerjaan
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
