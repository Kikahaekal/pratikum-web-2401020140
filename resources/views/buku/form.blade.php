<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $buku->exists ? 'Ubah Buku' : 'Tambah Buku' }}</title>
</head>
<body>
    <h1>{{ $buku->exists ? 'Ubah Buku' : 'Tambah Buku' }}</h1>

    <form
        method="POST"
        action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}"
    >
        @csrf

        @if ($buku->exists)
            @method('PUT')
        @endif

        <p>
            <label for="kode">Kode</label><br>
            <input id="kode" name="kode" value="{{ old('kode', $buku->kode) }}" required>
        </p>

        <p>
            <label for="judul">Judul</label><br>
            <input id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
        </p>

        <p>
            <label for="kategori_id">Kategori</label><br>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option
                        value="{{ $kategori->id }}"
                        @selected((string) old('kategori_id', $buku->kategori_id) === (string) $kategori->id)
                    >
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        @foreach ($errors->all() as $pesan)
            <p>{{ $pesan }}</p>
        @endforeach

        <button type="submit">Simpan</button>
    </form>

    <p><a href="{{ route('buku.index') }}">Kembali ke daftar buku</a></p>
</body>
</html>
