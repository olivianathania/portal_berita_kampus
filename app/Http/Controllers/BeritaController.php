<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    // Daftar berita (hanya yang berstatus terbit) + pencarian + filter kategori
    public function index(Request $request)
    {
        $artikel = Artikel::with(['kategori', 'penulis'])
            ->withCount('komentars')
            ->where('status', 'terbit')
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"))
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori_id', $k))
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('berita.index', compact('artikel', 'kategori'));
    }

    // Detail berita + komentar + berita terkait
    public function show(Artikel $artikel)
    {
        abort_unless($artikel->status === 'terbit', 404);

        $artikel->load([
            'kategori',
            'penulis',
            'komentars' => fn ($q) => $q->latest(),
        ]);

        $terkait = Artikel::where('status', 'terbit')
            ->where('kategori_id', $artikel->kategori_id)
            ->whereKeyNot($artikel->id)
            ->orderByDesc('tanggal_terbit')
            ->take(3)
            ->get();

        return view('berita.show', compact('artikel', 'terkait'));
    }

    // Simpan komentar dari pengunjung
    public function komentar(Request $request, Artikel $artikel)
    {
        abort_unless($artikel->status === 'terbit', 404);

        $data = $request->validate([
            'nama_pengomentar' => 'required|string|max:100',
            'isi_komentar'     => 'required|string|max:1000',
        ]);

        $artikel->komentars()->create($data);

        return redirect()
            ->to(route('berita.show', $artikel) . '#komentar')
            ->with('sukses', 'Komentar berhasil dikirim.');
    }
}