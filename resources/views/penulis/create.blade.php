@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Penulis</h3>

    <form action="{{ route('penulis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama"
                   class="form-control @error('nama') is-invalid @enderror"
                   value="{{ old('nama') }}">
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="bio" class="form-label">Bio (opsional)</label>
            <textarea name="bio" id="bio" rows="3"
                      class="form-control @error('bio') is-invalid @enderror">{{ old('bio') }}</textarea>
            @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('penulis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection