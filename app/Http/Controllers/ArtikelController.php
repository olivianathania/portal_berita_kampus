<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Penulis;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::with(['kategori', 'penulis'])->latest()->get();
        return view('artikel.index', compact('artikels'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $penulis = Penulis::orderBy('nama')->get();
        return view('artikel.create', compact('kategoris', 'penulis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id'    => 'required|exists:kategoris,id',
            'penulis_id'     => 'required|exists:penulis,id',
            'judul'          => 'required|string|max:150',
            'isi'            => 'required|string',
            'status'         => 'required|in:draft,terbit',
            'tanggal_terbit' => 'nullable|date',
        ]);

        if ($data['status'] === 'terbit' && empty($data['tanggal_terbit'])) {
            $data['tanggal_terbit'] = now()->toDateString();
        }

        Artikel::create($data);

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $penulis = Penulis::orderBy('nama')->get();
        return view('artikel.edit', compact('artikel', 'kategoris', 'penulis'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate([
            'kategori_id'    => 'required|exists:kategoris,id',
            'penulis_id'     => 'required|exists:penulis,id',
            'judul'          => 'required|string|max:150',
            'isi'            => 'required|string',
            'status'         => 'required|in:draft,terbit',
            'tanggal_terbit' => 'nullable|date',
        ]);

        if ($data['status'] === 'terbit' && empty($data['tanggal_terbit'])) {
            $data['tanggal_terbit'] = now()->toDateString();
        }

        $artikel->update($data);

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Artikel $artikel)
    {
        $artikel->delete();

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}