<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h3 class="mb-4">Data Pesan</h3>

    {{-- Tombol Aksi --}}
    <div class="mb-3 d-flex gap-2">
        {{-- Import Excel --}}
        <form action="{{ route('data-pesan.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" class="form-control d-inline" required>
            <button type="submit" class="btn btn-success mt-2">
                Import Excel
            </button>
        </form>

        {{-- Download Template --}}
        <a href="{{ route('data-pesan.template') }}" class="btn btn-primary align-self-start">
            Download Template
        </a>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Data --}}
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No HP Tujuan</th>
                <th>Isi Pesan</th>
                <th>Status</th>
                <th>Kode Pesan</th>
                <th>No Rekening</th>
                <th>Nama Nasabah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dataPesan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->no_hp_tujuan }}</td>
                    <td>{{ $item->isi_pesan }}</td>
                    <td>
                        @if ($item->status)
                            <span class="badge bg-success">True</span>
                        @else
                            <span class="badge bg-secondary">False</span>
                        @endif
                    </td>
                    <td>{{ $item->kode_pesan }}</td>
                    <td>{{ $item->no_rekening }}</td>
                    <td>{{ $item->nama_nasabah }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Data kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
