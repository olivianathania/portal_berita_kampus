@extends('layouts.app')

@section('content')
<h1 class="h4 mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    @foreach ([
        'Artikel'  => [$total['artikel'],  'artikel.index'],
        'Penulis'  => [$total['penulis'],  'penulis.index'],
        'Kategori' => [$total['kategori'], 'kategori.index'],
        'Komentar' => [$total['komentar'], 'komentar.index'],
    ] as $label => [$jumlah, $rute])
        <div class="col-6 col-lg-3">
            <a href="{{ route($rute) }}" class="text-decoration-none">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <div class="display-6">{{ $jumlah }}</div>
                        <div class="text-muted">{{ $label }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">Artikel terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($artikelTerbaru as $a)
                    <li class="list-group-item">
                        <a href="{{ route('artikel.edit', $a) }}">{{ $a->judul }}</a>
                        <span class="badge {{ $a->status === 'terbit' ? 'bg-success' : 'bg-secondary' }}">{{ $a->status }}</span>
                        <div class="small text-muted">
                            {{ $a->kategori->nama_kategori ?? '-' }} &middot; {{ $a->penulis->nama ?? '-' }}
                            &middot; {{ $a->created_at->diffForHumans() }}
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada artikel.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">Komentar terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($komentarTerbaru as $k)
                    <li class="list-group-item">
                        <strong>{{ $k->nama_pengomentar }}</strong>
                        <span class="small text-muted">di {{ $k->artikel->judul ?? '(artikel dihapus)' }}</span>
                        <div>{{ \Illuminate\Support\Str::limit($k->isi_komentar, 80) }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada komentar.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection