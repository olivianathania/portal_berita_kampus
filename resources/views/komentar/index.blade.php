@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Daftar Komentar</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Artikel</th>
                <th>Nama</th>
                <th>Komentar</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($komentars as $komentar)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $komentar->artikel->judul ?? '(artikel dihapus)' }}</td>
                    <td>{{ $komentar->nama_pengomentar }}</td>
                    <td>{{ $komentar->isi_komentar }}</td>
                    <td>{{ $komentar->created_at?->format('d/m/Y H:i') }}</td>
                    <td>
                        <form action="{{ route('komentar.destroy', $komentar) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus komentar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada komentar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection