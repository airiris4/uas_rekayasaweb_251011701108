
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Pekerjaan - TalentaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard">TalentaHub</a>
        <a href="/dashboard" class="btn btn-light btn-sm">Dashboard</a>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="text-primary fw-bold">Daftar Lowongan</h2>
    <p class="text-muted">Temukan pekerjaan dan kesempatan magang terbaik.</p>

    @if (Auth::user()->role == 'perusahaan')
        <a href="{{ url('/lowongan/create') }}" class="btn btn-success mb-4">
            + Tambah Lowongan
        </a>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($lowongan->count() > 0)

        <div class="row">
            @foreach ($lowongan as $item)

                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <h5 class="card-title fw-bold">
                                {{ $item->judul }}
                            </h5>

                            <p class="text-primary mb-2">
                                {{ $item->perusahaan->nama_perusahaan ?? 'Perusahaan' }}
                            </p>

                            <p>
                                <strong>Bidang:</strong>
                                {{ $item->bidang->nama_bidang ?? '-' }}
                            </p>

                            <p>
                                {{ Str::limit($item->deskripsi, 120) }}
                            </p>

                            <p class="text-danger">
                                <strong>Batas Pendaftaran:</strong>
                                {{ $item->batas_waktu->format('d-m-Y') }}
                            </p>

                            <span class="badge bg-success">
                                {{ ucfirst($item->status) }}
                            </span>
                            @if (Auth::user()->role == 'pelamar' &&
                            Auth::user()->pelamar)
                            <hr>
                            <a href="/lamaran/{{ $item->id }}"
                                class="btn btn-primary btn-sm">Lamar Sekarang</a>
                                @endif

                            @if (
                                Auth::user()->role == 'perusahaan' &&
                                Auth::user()->perusahaan &&
                                Auth::user()->perusahaan->id == $item->perusahaan_id
                            )
                                <hr>

                                <a href="/lowongan/{{ $item->id }}/edit"
                                   class="btn btn-warning btn-sm">
                                    Edit Lowongan
                                </a>
                                <a href="/perusahaan/lowongan/{{ $item->id }}/pelamar"
                                    class="btn btn-info btn-sm">
                                    Lihat Pelamar
                                </a>

                                <form action="/lowongan/{{ $item->id }}"
                                      method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus Lowongan
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>

            @endforeach
        </div>

    @else

        <div class="alert alert-info">
            Belum ada lowongan pekerjaan yang tersedia.
        </div>

    @endif

</div>

</body>
</html>
