<?php

namespace App\Http\Controllers;

use App\Models\Komentar;

class KomentarController extends Controller
{
    public function index()
    {
        $komentars = Komentar::with('artikel')->latest()->get();
        return view('komentar.index', compact('komentars'));
    }

    public function destroy(Komentar $komentar)
    {
        $komentar->delete();

        return redirect()->route('komentar.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}