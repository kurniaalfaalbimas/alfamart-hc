@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')

@section('content')

<div class="container-fluid">

    <!-- Welcome -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold">Selamat Datang di Admin Panel</h4>
            <p class="text-muted mb-0">
                Kelola data dan informasi Human Capital Portal melalui halaman administrator.
            </p>
        </div>
    </div>

    <!-- Ringkasan Data -->
    <h5 class="fw-bold mb-3">Ringkasan Data</h5>

    <div class="row g-4">

        <!-- Total Projects -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Projects</p>

                    <h2 class="fw-bold text-primary">
                        {{ $totalProjects ?? 0 }}
                    </h2>

                    <p class="text-muted small">
                        Data project Human Capital
                    </p>

                    <a href="{{ route('admin.projects.index') }}"
                       class="btn btn-primary">
                        Kelola Projects
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Users</p>

                    <h2 class="fw-bold text-success">
                        {{ $totalUsers ?? 0 }}
                    </h2>

                    <p class="text-muted small">
                        Data pengguna sistem
                    </p>

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-success">
                        Kelola Users
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Informasi Sistem -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold">Informasi Sistem</h5>

            <p class="text-muted mb-0">
                Sistem administrasi Human Capital Portal digunakan
                untuk mengelola data project, pengguna, dan layanan
                Human Capital.
            </p>
        </div>
    </div>

</div>

@endsection
