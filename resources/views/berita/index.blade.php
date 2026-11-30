@extends('berita.publik')

@section('title', 'Beranda - Portal Berita')

@section('content')
<form method="GET" action="{{ route('berita.index') }}" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari berita...">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-dark">Cari</button>
    </div>
</form>

<div class="row g-4">
    @forelse ($artikel as $a)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary align-self-start mb-2">{{ $a->kategori->nama_kategori ?? '-' }}</span>
                    <h5 class="card-title">
                        <a href="{{ route('berita.show', $a) }}" class="text-decoration-none text-dark">{{ $a->judul }}</a>
                    </h5>
                    <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit(strip_tags($a->isi), 110) }}</p>
                    <div class="mt-auto small text-muted">
                        {{ $a->penulis->nama ?? '-' }} &middot; {{ $a->tanggal_terbit?->translatedFormat('d M Y') }}
                        &middot; {{ $a->komentars_count }} komentar
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada berita yang cocok.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $artikel->links('pagination::bootstrap-5') }}
</div>
@endsection