
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelamar - TalentaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-3">Daftar Pelamar</h2>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h4>{{ $lowongan->judul }}</h4>
            <p class="text-muted mb-0">
                Total Pelamar: {{ $lowongan->lamaran->count() }}
            </p>
        </div>
    </div>

    @if($lowongan->lamaran->isEmpty())
        <div class="alert alert-info">
            Belum ada pelamar untuk lowongan ini.
        </div>
    @else
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Email</th>
                            <th>Tanggal Melamar</th>
                            <th>Status</th>
                            <th>CV</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowongan->lamaran as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->pelamar->nama_lengkap }}</td>
                                <td>{{ $item->pelamar->user->email }}</td>
                                <td>{{ $item->tanggal_melamar->format('d-m-Y') }}</td>
                                <td>
                                    <form action="/lamaran/{{ $item->id }}/status" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm mb-2">
                                            <option value="menunggu" {{ $item->status == 'menunggu' ? 'selected' : '' }}>
                                                Menunggu
                                            </option>
                                            <option value="diterima" {{ $item->status == 'diterima' ? 'selected' : '' }}>
                                                Diterima
                                            </option>
                                            <option value="ditolak" {{ $item->status == 'ditolak' ? 'selected' : '' }}>
                                                Ditolak
                                            </option>
                                        </select>
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Simpan Status
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <a href="{{ asset('storage/' . $item->file_cv) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-primary">
                                        Lihat CV
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <a href="/lowongan" class="btn btn-secondary mt-3">Kembali</a>
</div>

</body>
</html>
