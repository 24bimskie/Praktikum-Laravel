@extends('layouts.app')
@section('judul', 'Relasi Eloquent: Peminjaman dengan Anggota dan Buku')
@section('isi')
<table>
    <tr><th>No</th><th>Anggota</th><th>Buku</th><th>Tanggal</th></tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td><td>{{ $row->anggota->nama }}</td>
        <td>{{ $row->buku->judul_buku }}</td><td>{{ $row->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>
@endsection