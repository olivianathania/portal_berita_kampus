@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Artikel</h3>
        <a href="{{ route('artikel.create') }}" class="btn btn-primary">Tambah Artikel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Status</th>
                <th>Tanggal Terbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($artikels as $artikel)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $artikel->judul }}</td>
                    <td>{{ $artikel->kategori->nama_kategori }}</td>
                    <td>{{ $artikel->penulis->nama }}</td>
                    <td>
                        @if ($artikel->status === 'terbit')
                            <span class="badge bg-success">Terbit</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </td>
                    <td>{{ $artikel->tanggal_terbit?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        <a href="{{ route('artikel.edit', $artikel) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('artikel.destroy', $artikel) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus artikel ini? Komentarnya ikut terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection