
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Lamaran - TalentaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard">TalentaHub</a>
        <a href="/lowongan" class="btn btn-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Formulir Lamaran Pekerjaan</h4>
        </div>

        <div class="card-body">

            <h5>{{ $lowongan->judul }}</h5>
            <p class="text-muted">
                {{ $lowongan->perusahaan->nama_perusahaan ?? 'Perusahaan' }}
            </p>

            <hr>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/lamaran/{{ $lowongan->id }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Upload CV (PDF)
                    </label>

                    <input type="file"
                           name="file_cv"
                           class="form-control"
                           accept=".pdf,application/pdf"
                           required>

                    <small class="text-muted">
                        Format PDF, ukuran maksimal 2 MB.
                    </small>
                </div>

                <button type="submit" class="btn btn-success">
                    Kirim Lamaran
                </button>

                <a href="/lowongan" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
