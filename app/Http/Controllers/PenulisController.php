<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function index()
    {
        $penulis = Penulis::orderBy('nama')->get();
        return view('penulis.index', compact('penulis'));
    }

    public function create()
    {
        return view('penulis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:penulis,email',
            'bio'   => 'nullable|string',
        ]);

        Penulis::create($request->only('nama', 'email', 'bio'));

        return redirect()->route('penulis.index')
            ->with('success', 'Penulis berhasil ditambahkan.');
    }

    public function edit(Penulis $penulis)
    {
        return view('penulis.edit', compact('penulis'));
    }

    public function update(Request $request, Penulis $penulis)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:penulis,email,' . $penulis->id,
            'bio'   => 'nullable|string',
        ]);

        $penulis->update($request->only('nama', 'email', 'bio'));

        return redirect()->route('penulis.index')
            ->with('success', 'Penulis berhasil diubah.');
    }

    public function destroy(Penulis $penulis)
    {
        if ($penulis->artikels()->exists()) {
            return back()->with('error', 'Penulis masih punya artikel, tidak bisa dihapus.');
        }

        $penulis->delete();

        return redirect()->route('penulis.index')
            ->with('success', 'Penulis berhasil dihapus.');
    }
}