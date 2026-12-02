<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>
    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode" value="{{ old('kode') }}">
            @error('kode') <p>{{ $message }}</p> @enderror
        </div>
        <br>

        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}">
            @error('nama') <p>{{ $message }}</p> @enderror
        </div>
        <br>

        <div>
            <label>Jenjang</label><br>
            <select name="jenjang">
                @foreach (['S1', 'S2', 'S3'] as $j)
                    <option value="{{ $j }}" {{ old('jenjang') == $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            @error('jenjang') <p>{{ $message }}</p> @enderror
        </div>
        <br>

        <div>
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                @foreach (['Unggul', 'Terakreditasi'] as $a)
                    <option value="{{ $a }}" {{ old('akreditasi') == $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
            @error('akreditasi') <p>{{ $message }}</p> @enderror
        </div>
        <br>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan') }}</textarea>
            @error('keterangan') <p>{{ $message }}</p> @enderror
        </div>
        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>