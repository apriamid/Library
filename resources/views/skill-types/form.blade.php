@extends('layouts::index')

@section('title', isset($skillType) ? 'Edit Tipe Skill' : 'Tambah Tipe Skill')

@section('content')
<div class="container admin-wrap">
    <h2 class="mb-4">{{ isset($skillType) ? 'Edit Tipe Skill' : 'Tambah Tipe Skill' }}</h2>

    <form method="POST"
          action="{{ isset($skillType) ? route('skill-types.update', $skillType) : route('skill-types.store') }}">
        @csrf
        @isset($skillType)
            @method('PUT')
        @endisset

        <div class="mb-3">
            <label for="name" class="form-label">Nama Tipe Skill</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $skillType->name ?? '') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi Tipe Skill</label>
            <input type="text" name="description" id="description"
                   class="form-control @error('description') is-invalid @enderror"
                   value="{{ old('description', $skillType->description ?? '') }}">
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('skill-types.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
