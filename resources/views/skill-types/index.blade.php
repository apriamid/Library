@extends('layouts::index')

@section('title', 'Master Tipe Skill')

@section('content')
<div class="container admin-wrap">
    <h2 class="mb-4">Master Tipe Skill</h2>

    <a href="{{ route('skill-types.create') }}" class="btn btn-cobalt mb-3">+ Tambah Tipe Skill</a>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Skill</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($skillTypes as $skillType)
                    <tr>
                        <td>{{ $skillType->name }}</td>
                        <td>{{ $skillType->description }}</td>
                        <td class="text-center">{{ $skillType->skills_count }}</td>
                        <td>
                            <a href="{{ route('skill-types.edit', $skillType) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('skill-types.destroy', $skillType) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada tipe skill.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
