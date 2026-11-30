@extends('berita.publik')

@section('title', $artikel->judul)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <article class="card shadow-sm mb-4">
            <div class="card-body">
                <span class="badge bg-secondary mb-2">{{ $artikel->kategori->nama_kategori ?? '-' }}</span>
                <h1 class="h3">{{ $artikel->judul }}</h1>
                <p class="text-muted small">
                    Oleh {{ $artikel->penulis->nama ?? '-' }} &middot;
                    {{ $artikel->tanggal_terbit?->translatedFormat('d F Y') }}
                </p>
                <hr>
                <div>{!! nl2br(e($artikel->isi)) !!}</div>
            </div>
        </article>

        <section id="komentar" class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5">Komentar ({{ $artikel->komentars->count() }})</h2>

                @if (session('sukses'))
                    <div class="alert alert-success">{{ session('sukses') }}</div>
                @endif

                <form method="POST" action="{{ route('berita.komentar', $artikel) }}" class="mb-4">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="nama_pengomentar" value="{{ old('nama_pengomentar') }}"
                               class="form-control @error('nama_pengomentar') is-invalid @enderror" placeholder="Nama kamu">
                        @error('nama_pengomentar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <textarea name="isi_komentar" rows="3" class="form-control @error('isi_komentar') is-invalid @enderror"
                                  placeholder="Tulis komentar...">{{ old('isi_komentar') }}</textarea>
                        @error('isi_komentar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-dark">Kirim Komentar</button>
                </form>

                @forelse ($artikel->komentars as $k)
                    <div class="border-bottom pb-2 mb-2">
                        <strong>{{ $k->nama_pengomentar }}</strong>
                        <small class="text-muted">&middot; {{ $k->created_at->diffForHumans() }}</small>
                        <p class="mb-0">{{ $k->isi_komentar }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada komentar. Jadilah yang pertama!</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header">Berita terkait</div>
            <ul class="list-group list-group-flush">
                @forelse ($terkait as $t)
                    <li class="list-group-item">
                        <a href="{{ route('berita.show', $t) }}" class="text-decoration-none">{{ $t->judul }}</a>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada.</li>
                @endforelse
            </ul>
        </div>
        <a href="{{ route('berita.index') }}" class="btn btn-outline-dark w-100 mt-3">&larr; Kembali ke beranda</a>
    </div>
</div>
@endsection