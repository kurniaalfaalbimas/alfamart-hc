@extends('layouts.app')

@section('title', 'Data Projects')
@section('heading', 'Projects')

@section('content')

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Projects</h4>
            <p class="text-muted mb-0">Kelola project Human Capital.</p>
        </div>

        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
            + Tambah Project
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Project</th>
                            <th>Teknologi</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td>{{ $loop->iteration + ($projects->currentPage() - 1) * $projects->perPage() }}</td>

                                <td>
                                    @if($project->image)
                                        <img src="{{ asset('storage/' . $project->image) }}"
                                             width="65" height="50"
                                             style="object-fit:cover;border-radius:8px;"
                                             alt="Project">
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="fw-semibold">{{ $project->title }}</td>
                                <td>{{ $project->teknologi ?: '-' }}</td>

                                <td>
                                    @if($project->status == 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            {{ $project->status }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.projects.edit', $project->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger" type="submit">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data project.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $projects->links() }}
            </div>
        </div>
    </div>

</div>

@endsection
