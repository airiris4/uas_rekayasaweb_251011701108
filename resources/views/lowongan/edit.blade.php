
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Lowongan - TalentaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Lowongan Pekerjaan</h4>
        </div>

        <div class="card-body">
            <form action="/lowongan/{{ $lowongan->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Lowongan</label>
                    <input type="text" name="judul"
                        class="form-control"
                        value="{{ old('judul', $lowongan->judul) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bidang Pekerjaan</label>
                    <select name="bidang_id" class="form-select" required>
                        @foreach ($bidang as $item)
                            <option value="{{ $item->id }}"
                                {{ old('bidang_id', $lowongan->bidang_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_bidang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Pekerjaan</label>
                    <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Batas Waktu</label>
                    <input type="date" name="batas_waktu"
                        class="form-control"
                        value="{{ old('batas_waktu', $lowongan->batas_waktu->format('Y-m-d')) }}"
                        required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="/lowongan" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
