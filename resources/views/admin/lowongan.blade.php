
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lowongan - TalentaHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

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

    <div class="container mt-4">

        <h3>Seluruh Data Lowongan</h3>

        <p class="text-muted">
            Daftar lowongan pekerjaan dan magang di TalentaHub.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Judul Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Bidang</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($lowongan as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->judul }}</td>

                                <td>{{ $item->perusahaan->nama_perusahaan }}</td>

                                <td>{{ $item->bidang->nama_bidang }}</td>

                                <td>
                                    {{ $item->batas_waktu->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ ucfirst($item->status) }}
                                </td>

                                <td>
                                    <form action="/admin/lowongan/{{ $item->id }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini beserta seluruh lamarannya?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada lowongan.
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
