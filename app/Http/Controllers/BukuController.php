<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        $kategori = ['Fiksi', 'Non Fiksi', 'Pendidikan', 'Teknologi', 'Sejarah'];
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'  => 'required|string|unique:buku,kode_buku',
            'judul_buku' => 'required|string|max:255',
            'kategori'   => 'required|in:Fiksi,Non Fiksi,Pendidikan,Teknologi,Sejarah',
        ]);

        Buku::create($request->only(['kode_buku', 'judul_buku', 'kategori']));

        return redirect()->route('buku.index')->with('success', 'Data berhasil ditambahkan');
    }
}