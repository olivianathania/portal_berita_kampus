<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\Penulis;

class DashboardController extends Controller
{
    public function index()
    {
        $total = [
            'artikel'  => Artikel::count(),
            'penulis'  => Penulis::count(),
            'kategori' => Kategori::count(),
            'komentar' => Komentar::count(),
        ];

        $artikelTerbaru  = Artikel::with(['kategori', 'penulis'])->latest()->take(5)->get();
        $komentarTerbaru = Komentar::with('artikel')->latest()->take(5)->get();

        return view('dashboard.dashboard', compact('total', 'artikelTerbaru', 'komentarTerbaru'));
    }
}