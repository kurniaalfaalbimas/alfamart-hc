<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal informasi layanan Human Capital untuk kebutuhan akademik.">
    <title>Human Capital Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

@php
    $icons = [
        'employee-profile' => '👤',
        'attendance-online' => '🗓️',
        'overtime' => '⏱️',
        'performance' => '📊',
        'talent-development' => '🎓',
        'internal-career' => '🚀',
        'manpower-planning' => '👥',
        'perjanjian-kerja' => '📋',
        'so-warehouse' => '📦',
        'employee-relation' => '🤝',
    ];
@endphp

<!-- NAVBAR -->
<header id="beranda" class="sticky top-0 z-50 border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 lg:px-8">

        <!-- LOGO -->
        <a href="#beranda" class="text-2xl font-extrabold tracking-tight text-blue-900">
            Human<span class="text-red-600">Capital</span>
        </a>

        <!-- MENU NAVIGASI -->
        <nav aria-label="Navigasi utama"
             class="flex flex-wrap items-center gap-4 text-sm font-semibold">

            <a class="text-slate-600 transition hover:text-blue-700" href="#beranda">
                Beranda
            </a>

            <a class="text-slate-600 transition hover:text-blue-700" href="#profil">
                Profil Perusahaan
            </a>

            <a class="text-slate-600 transition hover:text-blue-700" href="#layanan">
                Layanan HC
            </a>

            <a class="text-slate-600 transition hover:text-blue-700" href="#kontak">
                Kontak
            </a>

            <!-- MENU ADMIN -->
            <a href="{{ route('admin.login') }}"
               style="display:inline-flex;background:#7b29d8;color:#ffffff;padding:10px 22px;border-radius:8px;font-weight:800;border:2px solid rgb(90,102,209);text-decoration:none;">
                Admin
            </a>

        </nav>
    </div>
</header>

<!-- HERO -->
<section class="bg-gradient-to-r from-blue-950 via-blue-900 to-blue-700 text-white">
    <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-20">

        <p class="mb-4 text-xs font-bold uppercase tracking-[0.24em] text-blue-100">
            People · Development · Growth
        </p>

        <h1 class="max-w-3xl text-4xl font-extrabold leading-tight sm:text-5xl">
            Human Capital Portal
        </h1>

        <p class="mt-5 max-w-2xl text-base leading-7 text-blue-50 sm:text-lg">
            Portal informasi sumber daya manusia untuk mendukung pengelolaan karyawan,
            pengembangan kompetensi, dan perjalanan karier secara terintegrasi.
        </p>

        <a href="#layanan"
           class="mt-8 inline-flex items-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-900 shadow-sm transition hover:bg-blue-50">
            Jelajahi Layanan
            <span class="ml-2" aria-hidden="true">→</span>
        </a>

    </div>
</section>

<main class="mx-auto max-w-7xl px-5 py-10 lg:px-8">

    <!-- LAYANAN HC -->
    <section id="layanan" class="scroll-mt-24">

        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-blue-700">
                    Layanan HC
                </p>

                <h2 class="mt-1 text-3xl font-extrabold text-blue-950">
                    Layanan Karyawan
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Jelajahi informasi layanan Human Capital yang tersedia.
                </p>
            </div>

            <div class="w-full sm:max-w-sm">
                <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                    Cari layanan
                </label>

                <input type="search" id="search"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-100"
                    placeholder="Ketik nama atau kategori layanan..."
                    aria-label="Cari layanan berdasarkan nama, kategori, atau deskripsi">
            </div>

        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3" id="serviceGrid">

            @forelse ($layanans as $item)

                <article class="service-card group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg"
                    data-search="{{ strtolower($item->nama_layanan . ' ' . $item->kategori . ' ' . $item->deskripsi . ' ' . $item->target_pengguna) }}">

                    <!-- GAMBAR LAYANAN -->
                    <div class="relative flex h-45 items-center justify-center overflow-hidden bg-gradient-to-br from-blue-50 to-slate-100">

                        @php
                            $gambarUrl = null;

                            if (!empty($item->gambar)) {
                                $namaGambar = basename($item->gambar);

                                // Prioritas pertama: gambar upload dari admin
                                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($item->gambar)) {
                                    $gambarUrl = asset('storage/' . $item->gambar);
                                }

                                // Alternatif kedua: gambar lama di public/layanan
                                elseif (file_exists(public_path('layanan/' . $namaGambar))) {
                                    $gambarUrl = asset('layanan/' . $namaGambar);
                                }
                            }
                        @endphp

                        @if($gambarUrl)
                            <img src="{{ $gambarUrl }}"
                                 alt="Ilustrasi {{ $item->nama_layanan }}"
                                 class="h-full w-full object-contain p-3 transition duration-300"
                                 loading="lazy"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        @endif

                        <div class="fallback-icon {{ $gambarUrl ? 'hidden' : 'flex' }} absolute inset-0 items-center justify-center text-5xl"
                             aria-hidden="true">
                            {{ $icons[$item->slug] ?? '📌' }}
                        </div>

                    </div>

                    <!-- INFORMASI LAYANAN -->
                    <div class="flex flex-1 flex-col p-6">

                        <div class="mb-3 flex flex-wrap items-center gap-2">

                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800">
                                {{ $item->kategori }}
                            </span>

                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                {{ $item->status }}
                            </span>

                        </div>

                        <h3 class="text-lg font-bold leading-snug text-slate-900">
                            {{ $item->nama_layanan }}
                        </h3>

                        <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">
                            {{ $item->deskripsi }}
                        </p>

                        <p class="mt-3 text-xs text-slate-500">
                            Target pengguna:
                            <span class="font-semibold text-slate-700">
                                {{ $item->target_pengguna }}
                            </span>
                        </p>

                        <a href="{{ route('layanan.detail', ['slug' => $item->slug]) }}"
                           class="mt-5 inline-flex items-center self-start font-bold text-blue-700 transition hover:text-red-600">
                            Lihat Detail
                            <span class="ml-2" aria-hidden="true">→</span>
                        </a>

                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="font-semibold text-slate-800">
                        Belum ada layanan yang tersedia.
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Pastikan Seeder sudah dijalankan dan data berstatus Aktif.
                    </p>
                </div>

            @endforelse

            <div class="hidden rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center sm:col-span-2 xl:col-span-3"
                 id="emptyMessage">

                <p class="font-semibold text-slate-800">
                    Layanan tidak ditemukan.
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Coba gunakan kata kunci yang berbeda.
                </p>

            </div>

        </div>
    </section>

    <!-- PROFIL PERUSAHAAN -->
    <section id="profil"
        class="mt-12 scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9">

        <p class="text-sm font-bold uppercase tracking-wider text-blue-700">
            Profil Perusahaan
        </p>

        <h2 class="mt-2 text-2xl font-extrabold text-blue-950">
            Tentang Human Capital
        </h2>

        <p class="mt-4 max-w-4xl leading-7 text-slate-600">
            Human Capital berfokus pada pengelolaan dan pengembangan sumber daya manusia melalui administrasi karyawan,
            peningkatan kompetensi, evaluasi kinerja, hubungan kerja, serta perencanaan karier.
        </p>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">

            <div class="rounded-xl bg-slate-50 p-5">
                <p class="font-bold text-blue-950">People</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Mendukung administrasi dan kebutuhan karyawan.
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-5">
                <p class="font-bold text-blue-950">Development</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Mendorong pembelajaran dan pengembangan kompetensi.
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-5">
                <p class="font-bold text-blue-950">Growth</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Mendukung kinerja dan pertumbuhan karier.
                </p>
            </div>

        </div>
    </section>

    <!-- KONTAK -->
    <section id="kontak"
        class="mt-6 scroll-mt-24 rounded-2xl bg-blue-50 p-7 sm:p-9">

        <p class="text-sm font-bold uppercase tracking-wider text-blue-700">
            Kontak
        </p>

        <h2 class="mt-2 text-2xl font-extrabold text-blue-950">
            Informasi dan Kontak
        </h2>

        <p class="mt-3 max-w-3xl leading-7 text-slate-600">
            PT. Sumber Alfaria Trijaya TBK - Parung
        </p>

        <p class="mt-4 rounded-xl border border-blue-100 bg-white p-4 text-sm text-slate-600">
           No., Jl. Serpong Parung No.57, Waru, Kec. Gn. Sindur, Kabupaten Bogor, Jawa Barat 16340 
        </p>

    </section>

</main>

<!-- FOOTER -->
<footer class="mt-10 border-t border-slate-200 bg-white">

    <div class="mx-auto max-w-7xl px-5 py-6 text-center text-sm text-slate-500 lg:px-8">
        © {{ date('Y') }} Human Capital Portal · Proyek Akademik Rekayasa Web
    </div>

</footer>

<!-- SEARCH SCRIPT -->
<script>
    const searchInput = document.getElementById('search');
    const serviceCards = document.querySelectorAll('.service-card');
    const emptyMessage = document.getElementById('emptyMessage');

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        serviceCards.forEach(function (card) {

            const searchableText = (card.dataset.search || card.textContent).toLowerCase();
            const matches = searchableText.includes(keyword);

            card.classList.toggle('hidden', !matches);

            if (matches) {
                visibleCount++;
            }

        });

        emptyMessage.classList.toggle('hidden', visibleCount !== 0);

    });
</script>

</body>
</html>
