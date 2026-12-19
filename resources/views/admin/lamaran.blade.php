
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lamaran - TalentaHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand fw-bold">
                TalentaHub - Admin
            </span>

            <a href="/admin/dashboard" class="btn btn-light btn-sm">
                Dashboard
            </a>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container mt-4">

        <h3>Seluruh Data Lamaran</h3>

        <p class="text-muted">
            Daftar seluruh lamaran pekerjaan yang masuk ke TalentaHub.
        </p>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Email</th>
                            <th>Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Tanggal Melamar</th>
                            <th>Status</th>
                            <th>CV</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lamaran as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->pelamar->nama_lengkap }}
                                </td>

                                <td>
                                    {{ $item->pelamar->user->email }}
                                </td>

                                <td>
                                    {{ $item->lowongan->judul }}
                                </td>

                                <td>
                                    {{ $item->lowongan->perusahaan->nama_perusahaan }}
                                </td>

                                <td>
                                    {{ $item->tanggal_melamar->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if ($item->status == 'diterima')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif ($item->status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ asset('storage/' . $item->file_cv) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-primary">
                                        Lihat CV
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada lamaran masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

</body>
</html>
