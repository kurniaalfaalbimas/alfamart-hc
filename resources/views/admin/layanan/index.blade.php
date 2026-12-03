@extends('layouts.app')

@section('title', 'Data Layanan HC')
@section('heading', 'Layanan Human Capital')

@section('content')

<div class="container-fluid py-3">

    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1">Data Layanan Human Capital</h4>
            <p class="text-muted mb-0">
                Kelola seluruh layanan Human Capital.
            </p>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('admin.layanan.pdf') }}"
               class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i>
                Cetak PDF
            </a>

            <a href="{{ route('admin.layanan.create') }}"
               class="btn btn-primary">
                + Tambah Layanan
            </a>

        </div>

    </div>


    <!-- PESAN SUKSES -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif


    <!-- PESAN ERROR -->
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- TABEL LAYANAN -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="55">No</th>
                            <th width="100">Gambar</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Target Pengguna</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($layanans as $layanan)

                            <tr>

                                <!-- NOMOR -->
                                <td>
                                    {{ $loop->iteration + ($layanans->currentPage() - 1) * $layanans->perPage() }}
                                </td>


                                <!-- GAMBAR -->
                                <td>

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

                                    @if($gambarUrl)

                                        <img src="{{ $gambarUrl }}"
                                             alt="{{ $layanan->nama_layanan }}"
                                             width="65"
                                             height="55"
                                             style="object-fit:cover;border-radius:8px;">

                                    @else

                                        <div class="bg-light text-secondary d-flex align-items-center justify-content-center"
                                             style="width:65px;height:55px;border-radius:8px;font-size:11px;">
                                            No Image
                                        </div>

                                    @endif

                                </td>


                                <!-- NAMA LAYANAN -->
                                <td>
                                    <strong>{{ $layanan->nama_layanan }}</strong>
                                </td>


                                <!-- KATEGORI -->
                                <td>
                                    {{ $layanan->kategori }}
                                </td>


                                <!-- TARGET PENGGUNA -->
                                <td>
                                    {{ $layanan->target_pengguna }}
                                </td>


                                <!-- STATUS -->
                                <td>

                                    @if($layanan->status === 'Aktif')

                                        <span class="badge bg-success">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            {{ $layanan->status }}
                                        </span>

                                    @endif

                                </td>


                                <!-- AKSI -->
                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('admin.layanan.edit', $layanan->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.layanan.destroy', $layanan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <div class="text-muted">
                                        <h6 class="fw-bold">Belum Ada Data Layanan</h6>
                                        <p class="mb-0">
                                            Silakan tambahkan layanan baru.
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">
                    Menampilkan
                    {{ $layanans->firstItem() ?? 0 }}
                    sampai
                    {{ $layanans->lastItem() ?? 0 }}
                    dari
                    {{ $layanans->total() }}
                    data layanan
                </small>

                <div>
                    {{ $layanans->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
