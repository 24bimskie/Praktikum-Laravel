<!-- resources/views/join/aktif.blade.php -->
@extends('layouts.app')
@section('judul', 'Anggota yang Pernah Meminjam (has)')
@section('isi')
<table>
    <tr><th>No</th><th>Nama</th></tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td><td>{{ $row->nama }}</td>
    </tr>
    @endforeach
</table>
@endsection