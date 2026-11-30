<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>

    <p>Masuk sebagai {{ auth()->user()->name }}</p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    <p><a href="{{ route('buku.create') }}">Tambah Buku</a></p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($bukus->isEmpty())
        <p>Belum ada data buku.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bukus as $buku)
                    <tr>
                        <td>{{ $buku->kode }}</td>
                        <td>{{ $buku->judul }}</td>
                        <td>{{ $buku->kategori->nama }}</td>
                        <td>
                            <a href="{{ route('buku.edit', $buku) }}">Ubah</a>
                            <form action="{{ route('buku.destroy', $buku) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus buku ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
