@extends('layouts::index')

@section('title', 'Master Skill')

@section('content')
<div class="container admin-wrap">
    <h2 class="mb-4">Master Skill</h2>

    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <a href="{{ route('skills.create') }}" class="btn btn-cobalt">+ Tambah Skill</a>

        <form action="{{ route('skills.index') }}" method="GET" class="d-flex gap-2">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul skill...">
            <button class="btn btn-ink">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tipe Skill</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($skills as $skill)
                    <tr>
                        <td>{{ $skill->title }}</td>
                        <td>{{ $skill->skillType?->name ?? '-' }}</td>
                        <td>{{ $skill->synopsis }}</td>
                        <td>
                            @if ($skill->image)
                                <img src="{{ asset('storage/' . $skill->image) }}" width="150" alt="{{ $skill->title }}">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('skills.edit', $skill) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('skills.destroy', $skill) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada skill.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $skills->links() }}
</div>
@endsection
