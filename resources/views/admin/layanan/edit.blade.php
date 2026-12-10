@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Layanan</h3>
        <p class="text-muted mb-0">Perbarui informasi layanan Human Capital.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.layanan.update', $layanan->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Layanan</label>
                    <input type="text"
                           name="nama_layanan"
                           class="form-control @error('nama_layanan') is-invalid @enderror"
                           value="{{ old('nama_layanan', $layanan->nama_layanan) }}">

                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text"
                           name="kategori"
                           class="form-control @error('kategori') is-invalid @enderror"
                           value="{{ old('kategori', $layanan->kategori) }}">

                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Slug</label>
                    <input type="text"
                           name="slug"
                           class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $layanan->slug) }}">

                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Target Pengguna</label>
                    <input type="text"
                           name="target_pengguna"
                           class="form-control @error('target_pengguna') is-invalid @enderror"
                           value="{{ old('target_pengguna', $layanan->target_pengguna) }}">

                    @error('target_pengguna')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>
                    @php
                        $gambarUrl = null;

                        if ($layanan->gambar) {
                            $namaGambar = basename($layanan->gambar);

                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($layanan->gambar)) {
                                $gambarUrl = asset('storage/' . $layanan->gambar);
                            } elseif (file_exists(public_path('layanan/' . $namaGambar))) {
                                $gambarUrl = asset('layanan/' . $namaGambar);
                            }
                        }
                    @endphp
                    <div class="mb-2">
                        @if($gambarUrl)
                            <img src="{{ $gambarUrl }}"
                                 alt="Gambar layanan"
                                 width="150"
                                 style="border-radius: 10px;">
                        @else
                            <p class="text-muted">Belum ada gambar.</p>
                        @endif
                    </div>

                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*">

                    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        <option value="Aktif"
                            {{ old('status', $layanan->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                            {{ old('status', $layanan->status) == 'Nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Update Layanan
                    </button>

                    <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
