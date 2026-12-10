<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel - Alfamart HC')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172554;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
        }

        .sidebar-brand {
            font-size: 21px;
            font-weight: bold;
            padding: 10px 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 25px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #3730a3;
            color: white;
        }

        .sidebar .active {
            background: #4338ca;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-area {
            padding: 30px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .content-area {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            ALFAMART HC
            <div class="small fw-normal mt-1" style="color:#cbd5e1;">
                Human Capital Portal
            </div>
        </div>

        <div class="small text-uppercase mb-2 px-3"
             style="color:#94a3b8;">
            Menu Utama
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.projects.index') }}"
           class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            Projects
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            Users
        </a>

        <a href="{{ route('admin.layanan.index') }}"
           class="{{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
            Layanan HC
        </a>

        <hr style="border-color:rgba(255,255,255,.2);">

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="btn btn-outline-light w-100">
                Logout
            </button>
        </form>
    </aside>


    <main class="main-content">

        <header class="topbar">
            <div>
                <h5 class="mb-0 fw-bold">@yield('heading', 'Dashboard')</h5>
            </div>

            <div class="text-muted">
                Halo, {{ session('admin_name', 'Administrator') }}
            </div>
        </header>

        <section class="content-area">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
