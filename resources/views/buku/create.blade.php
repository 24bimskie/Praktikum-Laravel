<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>
    <h2>Form Tambah Buku</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <p>
            <label>Kode Buku</label><br>
            <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="BK-001">
        </p>

        <p>
            <label>Judul Buku</label><br>
            <input type="text" name="judul_buku" value="{{ old('judul_buku') }}">
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k }}" {{ old('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}">Kembali</a>
    </form>
</body>
</html>