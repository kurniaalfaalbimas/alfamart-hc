<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Human Capital Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-blue-900">
                Human<span class="text-red-600">Capital</span>
            </h1>
            <p class="text-sm text-slate-500 mt-2">Administrator Portal</p>
            <div class="w-16 h-1 bg-blue-700 mx-auto mt-4 rounded-full"></div>
        </div>

        <h2 class="text-2xl font-bold text-slate-800 mb-2">
            Selamat Datang
        </h2>
        <p class="text-slate-500 text-sm mb-6">
            Silakan login untuk mengelola website Human Capital.
        </p>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.authenticate') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Email Administrator
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@example.com"
                    required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold py-3 rounded-lg transition duration-200"
            >
                Login
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-sm text-blue-700 hover:underline">
                 Kembali ke halaman utama
            </a>
        </div>

        <p class="text-center text-xs text-slate-400 mt-8">
            © 2026 Human Capital Portal
        </p>

    </div>

</body>
</html>
