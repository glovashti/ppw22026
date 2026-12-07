@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Daftar Project</h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <a href="{{ route('post.projects.create') }}" class="text-blue-600">+ Tambah Project</a>

        <table class="w-full mt-4 text-left">
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>{{ $project->category?->name }}</td>
                        <td>{{ $project->status }}</td>
                        <td>
                            <form action="{{ route('post.projects.destroy', $project->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus project ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada project.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $projects->links() }}</div>
    </div>
@endsection