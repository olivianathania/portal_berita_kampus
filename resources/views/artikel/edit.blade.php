@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Ubah Artikel</h3>

    <form action="{{ route('artikel.update', $artikel) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul"
                   class="form-control @error('judul') is-invalid @enderror"
                   value="{{ old('judul', $artikel->judul) }}">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="kategori_id" class="form-label">Kategori</label>
            <select name="kategori_id" id="kategori_id"
                    class="form-select @error('kategori_id') is-invalid @enderror">
                <option value="">-- Pilih kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $artikel->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="penulis_id" class="form-label">Penulis</label>
            <select name="penulis_id" id="penulis_id"
                    class="form-select @error('penulis_id') is-invalid @enderror">
                <option value="">-- Pilih penulis --</option>
                @foreach ($penulis as $p)
                    <option value="{{ $p->id }}"
                        {{ old('penulis_id', $artikel->penulis_id) == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
            @error('penulis_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi</label>
            <textarea name="isi" id="isi" rows="8"
                      class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel->isi) }}</textarea>
            @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status"
                    class="form-select @error('status') is-invalid @enderror">
                <option value="draft" {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="terbit" {{ old('status', $artikel->status) == 'terbit' ? 'selected' : '' }}>Terbit</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_terbit" class="form-label">Tanggal Terbit (opsional)</label>
            <input type="date" name="tanggal_terbit" id="tanggal_terbit"
                   class="form-control @error('tanggal_terbit') is-invalid @enderror"
                   value="{{ old('tanggal_terbit', $artikel->tanggal_terbit?->format('Y-m-d')) }}"
            @error('tanggal_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection