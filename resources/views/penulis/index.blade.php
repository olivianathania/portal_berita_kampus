@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Penulis</h3>
        <a href="{{ route('penulis.create') }}" class="btn btn-primary">Tambah Penulis</a>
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
                <th>Nama</th>
                <th>Email</th>
                <th>Bio</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penulis as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->bio }}</td>
                    <td>
                        <a href="{{ route('penulis.edit', $p) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('penulis.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus penulis ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada penulis.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection