
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lowongan - TalentaHub</title>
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
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-body p-4">

                    <h3 class="text-primary fw-bold mb-4">Tambah Lowongan Pekerjaan</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ url('/lowongan') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Judul Lowongan</label>
                            <input type="text" name="judul" class="form-control"
                                   value="{{ old('judul') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bidang Pekerjaan</label>
                            <select name="bidang_id" class="form-select" required>
                                <option value="">-- Pilih Bidang --</option>
                                @foreach ($bidang as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('bidang_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_bidang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Pekerjaan</label>
                            <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Batas Pendaftaran</label>
                            <input type="date" name="batas_waktu" class="form-control"
                                   value="{{ old('batas_waktu') }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Simpan Lowongan
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
