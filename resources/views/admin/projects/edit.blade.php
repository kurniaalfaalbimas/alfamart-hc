@extends('layouts.app')

@section('title', 'Edit Project')
@section('heading', 'Edit Project')

@section('content')

<div class="container-fluid py-3">

    <h4 class="fw-bold mb-1">Edit Project</h4>
    <p class="text-muted mb-4">Perbarui informasi project.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.projects.update', $project->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Project</label>
                    <input type="text" name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $project->title) }}">

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Teknologi</label>
                    <input type="text" name="teknologi"
                           class="form-control @error('teknologi') is-invalid @enderror"
                           value="{{ old('teknologi', $project->teknologi) }}">

                    @error('teknologi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>

                    @if($project->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $project->image) }}"
                                 width="150"
                                 style="border-radius:10px;"
                                 alt="Project">
                        </div>
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" name="image"
                           class="form-control @error('image') is-invalid @enderror"
                           accept="image/*">

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="In Progress"
                            {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>
                            In Progress
                        </option>

                        <option value="Selesai"
                            {{ old('status', $project->status) == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Project
                </button>

                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
