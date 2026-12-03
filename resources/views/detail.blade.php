@php
    $detailKonten = [
        'employee-profile' => [
            'judul' => 'Pengelolaan Profil Karyawan',
            'deskripsi' => 'Layanan untuk membantu pengelolaan informasi identitas, jabatan, unit kerja, dan data administrasi karyawan.',
            'fitur' => [
                'Informasi identitas dan data karyawan',
                'Informasi jabatan dan unit kerja',
                'Referensi data administrasi karyawan',
            ],
        ],
        'attendance-online' => [
            'judul' => 'Pengelolaan Kehadiran',
            'deskripsi' => 'Layanan informasi kehadiran karyawan untuk mendukung pemantauan jadwal dan kedisiplinan kerja.',
            'fitur' => [
                'Informasi jadwal kerja',
                'Rekap kehadiran karyawan',
                'Referensi pencatatan keterlambatan',
            ],
        ],
        'overtime' => [
            'judul' => 'Pengelolaan Jam Lembur',
            'deskripsi' => 'Layanan informasi pencatatan jam lembur untuk membantu pemantauan waktu kerja tambahan.',
            'fitur' => [
                'Informasi waktu lembur',
                'Pencatatan durasi lembur',
                'Referensi rekap jam kerja tambahan',
            ],
        ],
        'performance' => [
            'judul' => 'Evaluasi Kinerja Karyawan',
            'deskripsi' => 'Layanan untuk memberikan gambaran mengenai evaluasi kinerja dan pencapaian target karyawan.',
            'fitur' => [
                'Informasi indikator kinerja',
                'Pemantauan pencapaian target',
                'Referensi evaluasi kinerja',
            ],
        ],
        'talent-development' => [
            'judul' => 'Pengembangan Kompetensi',
            'deskripsi' => 'Layanan informasi pelatihan untuk mendukung peningkatan pengetahuan dan keterampilan karyawan.',
            'fitur' => [
                'Informasi program pelatihan',
                'Pengembangan kompetensi',
                'Referensi kegiatan pembelajaran',
            ],
        ],
        'internal-career' => [
            'judul' => 'Informasi Pengembangan Karier',
            'deskripsi' => 'Layanan informasi peluang pengembangan profesi dan jenjang karier di lingkungan perusahaan.',
            'fitur' => [
                'Informasi jenjang karier',
                'Referensi pengembangan profesi',
                'Informasi peluang pengembangan diri',
            ],
        ],
        'manpower-planning' => [
            'judul' => 'Perencanaan Kebutuhan Tenaga Kerja',
            'deskripsi' => 'Layanan untuk mendukung perencanaan kebutuhan karyawan sesuai kebutuhan operasional.',
            'fitur' => [
                'Informasi kebutuhan tenaga kerja',
                'Perencanaan penempatan karyawan',
                'Referensi kebutuhan SDM',
            ],
        ],
        'perjanjian-kerja' => [
            'judul' => 'Administrasi Perjanjian Kerja',
            'deskripsi' => 'Layanan informasi mengenai administrasi dan dokumentasi hubungan kerja.',
            'fitur' => [
                'Informasi dokumen perjanjian kerja',
                'Referensi administrasi ketenagakerjaan',
                'Informasi dokumentasi hubungan kerja',
            ],
        ],
        'so-warehouse' => [
            'judul' => 'Koordinasi Stock Opname',
            'deskripsi' => 'Layanan informasi simulasi stock opname untuk mendukung koordinasi tim toko dan operasional gudang.',
            'fitur' => [
                'Persiapan barang dan area toko',
                'Koordinasi tim sebelum stock opname',
                'Pencatatan dan evaluasi hasil pemeriksaan',
            ],
        ],
        'employee-relation' => [
            'judul' => 'Hubungan dan Komunikasi Karyawan',
            'deskripsi' => 'Layanan informasi untuk mendukung komunikasi, hubungan kerja, dan penyelesaian permasalahan karyawan.',
            'fitur' => [
                'Informasi komunikasi internal',
                'Referensi hubungan kerja',
                'Dukungan penyampaian masukan karyawan',
            ],
        ],
    ];

    $konten = $detailKonten[$layanan->slug] ?? [
        'judul' => $layanan->nama_layanan,
        'deskripsi' => $layanan->deskripsi,
        'fitur' => [],
    ];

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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $layanan->nama_layanan }} | Human Capital Portal</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f5f9;
            color: #202b3c;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .topbar {
            background: #fff;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 2px 12px #14213d12;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #183d70;
        }

        .brand span {
            color: #ed2939;
        }

        .navigation {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }

        .navigation a {
            color: #526681;
            font-size: 14px;
        }

        .navigation a:hover {
            color: #ed2939;
        }

        .hero {
            background: linear-gradient(120deg, #183d70, #3567ad);
            color: white;
            padding: 48px 7%;
        }

        .tag {
            color: #dce8ff;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 14px;
        }

        .hero h1 {
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .hero p {
            max-width: 700px;
        }

        .container {
            max-width: 1180px;
            margin: auto;
            padding: 30px 24px;
        }

        .back-link {
            display: inline-block;
            color: #1755a6;
            margin-bottom: 24px;
            font-weight: 600;
        }

        .back-link:hover {
            color: #ed2939;
        }

        .card {
            background: white;
            border: 1px solid #e0e6ef;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 24px;
        }

        .category {
            display: inline-block;
            background: #eef3ff;
            color: #315c9c;
            font-size: 12px;
            padding: 5px 13px;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        h2 {
            color: #183d70;
            font-size: 25px;
            margin-bottom: 12px;
        }

        h3 {
            color: #183d70;
            font-size: 20px;
            margin: 24px 0 14px;
        }

        .description {
            color: #526681;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        .info-item {
            background: #f3f5f9;
            border-radius: 12px;
            padding: 18px;
            overflow-wrap: anywhere;
        }

        .info-item strong {
            display: block;
            margin-bottom: 8px;
            color: #202b3c;
        }

        .features {
            list-style: none;
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .features li {
            background: #f3f5f9;
            padding: 14px 16px;
            border-radius: 10px;
        }

        .features li::before {
            content: "✓";
            color: #1755a6;
            font-weight: bold;
            margin-right: 12px;
        }

        .note {
            background: #eaf0ff;
            color: #526681;
            padding: 18px;
            border-radius: 12px;
            margin-top: 22px;
            font-size: 14px;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading p {
            color: #65758b;
            font-size: 14px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .service-card {
            background: white;
            border: 1px solid #e0e6ef;
            border-radius: 16px;
            padding: 22px;
            transition: transform .2s, box-shadow .2s;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px #14213d12;
        }

        .icon {
            display: flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            background: #eaf0ff;
            border-radius: 13px;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .service-card h3 {
            font-size: 17px;
            color: #202b3c;
            margin: 12px 0 8px;
        }

        .service-card p {
            color: #65758b;
            font-size: 14px;
            margin-bottom: 14px;
        }

        .service-card a {
            color: #1755a6;
            font-weight: 600;
            font-size: 13px;
        }

        .service-card a:hover {
            color: #ed2939;
        }

        .muted {
            color: #65758b;
            font-size: 14px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #65758b;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .topbar {
                padding: 16px 5%;
            }

            .navigation {
                gap: 13px;
            }

            .hero {
                padding: 38px 6%;
            }

            .container {
                padding: 24px 16px;
            }

            .card {
                padding: 22px;
            }

            .info-grid,
            .service-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="topbar" id="beranda">
    <a href="{{ route('home') }}" class="brand">
        Human<span>Capital</span>
    </a>

    <nav class="navigation">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('home') }}#profil">Profil Perusahaan</a>
        <a href="{{ route('home') }}#layanan">Layanan HC</a>
        <a href="{{ route('home') }}#kontak">Kontak</a>
    </nav>
</header>

<section class="hero">
    <div class="tag">PEOPLE · DEVELOPMENT · GROWTH</div>

    <h1>{{ $layanan->nama_layanan }}</h1>

    <p>{{ $konten['deskripsi'] }}</p>
</section>

<main class="container">

    <a href="{{ route('home') }}" class="back-link">
        ← Kembali ke Beranda
    </a>

    <section class="card">
        <span class="category">{{ $layanan->kategori }}</span>

        <h2>Tentang Layanan</h2>

        <p class="description">{{ $konten['deskripsi'] }}</p>

        <h3>Informasi Layanan</h3>

        <div class="info-grid">
            <div class="info-item">
                <strong>Nama Layanan</strong>
                {{ $layanan->nama_layanan }}
            </div>

            <div class="info-item">
                <strong>Kategori</strong>
                {{ $layanan->kategori }}
            </div>

            <div class="info-item">
                <strong>Target Pengguna</strong>
                {{ $layanan->target_pengguna }}
            </div>

            <div class="info-item">
                <strong>Status</strong>
                {{ $layanan->status }}
            </div>

            <div class="info-item">
                <strong>Slug Layanan</strong>
                {{ $layanan->slug }}
            </div>
        </div>
    </section>

    <section class="card">
        <h2>Manfaat Layanan</h2>

        <p class="description">
            Layanan ini dirancang untuk mendukung proses Human Capital,
            meningkatkan efisiensi administrasi, serta mempermudah akses
            informasi bagi pengguna sesuai dengan fungsi layanan.
        </p>

        <h3>Informasi dan Cakupan Layanan</h3>

        @if (count($konten['fitur']))
            <ul class="features">
                @foreach ($konten['fitur'] as $fitur)
                    <li>{{ $fitur }}</li>
                @endforeach
            </ul>
        @else
            <p class="muted">Informasi cakupan layanan belum tersedia.</p>
        @endif

        <div class="note">
            Informasi ini merupakan bagian dari prototipe akademik
            Human Capital Portal, bukan portal resmi perusahaan.
        </div>
    </section>

    <section>
        <div class="section-heading">
            <h2>Layanan Lainnya</h2>
            <p>Jelajahi layanan Human Capital lainnya.</p>
        </div>

        <div class="service-grid">
            @forelse ($layananLain as $item)
                <article class="service-card">
                    <div class="icon">
                        {{ $icons[$item->slug] ?? '📌' }}
                    </div>

                    <span class="category">
                        {{ $item->kategori }}
                    </span>

                    <h3>{{ $item->nama_layanan }}</h3>

                    <p>{{ $item->deskripsi }}</p>

                    <a href="{{ route('layanan.detail', ['slug' => $item->slug]) }}">
                        Lihat Detail →
                    </a>
                </article>
            @empty
                <p class="muted">Belum ada layanan lainnya.</p>
            @endforelse
        </div>
    </section>

</main>

<footer>
    © 2026 Human Capital Portal · Proyek Akademik Rekayasa Web
</footer>

</body>
</html>
