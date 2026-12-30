@extends('layouts::index')

@section('title', isset($skill) ? 'Edit Skill' : 'Tambah Skill')

@section('content')
<div class="container admin-wrap">
    <h2 class="mb-4">{{ isset($skill) ? 'Edit Skill' : 'Tambah Skill' }}</h2>

    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($skill) ? route('skills.update', $skill) : route('skills.store') }}">
        @csrf
        @isset($skill)
            @method('PUT')
        @endisset

        <div class="mb-3">
            <label for="skill_type_id" class="form-label">Pilih Tipe Skill</label>
            <select class="form-select @error('skill_type_id') is-invalid @enderror" id="skill_type_id" name="skill_type_id" required>
                <option value="">-- Pilih Tipe Skill --</option>
                @foreach ($skillTypes as $skillType)
                    <option value="{{ $skillType->id }}"
                        @selected($skillType->id == old('skill_type_id', $skill->skill_type_id ?? ''))>
                        {{ $skillType->name }}
                    </option>
                @endforeach
            </select>
            @error('skill_type_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Nama Skill</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $skill->title ?? '') }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="synopsis" class="form-label">Deskripsi Skill</label>
            <input type="text" name="synopsis" id="synopsis"
                   class="form-control @error('synopsis') is-invalid @enderror"
                   value="{{ old('synopsis', $skill->synopsis ?? '') }}">
            @error('synopsis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar</label>
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if (isset($skill) && $skill->image)
                <p class="mt-2 mb-1">Gambar saat ini (kosongkan jika tidak ingin mengganti):</p>
                <img src="{{ asset('storage/' . $skill->image) }}" width="200" alt="{{ $skill->title }}">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('skills.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
