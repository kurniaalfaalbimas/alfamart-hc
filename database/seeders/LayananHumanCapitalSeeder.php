<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananHumanCapitalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('layanan_human_capitals')->insert([
            [
                'nama_layanan' => 'Employee Profile',
                'kategori' => 'Administrasi',
                'slug' => 'employee-profile',
                'deskripsi' => 'Informasi profil dan data karyawan.',
                'gambar' => 'employee-profile.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Attendance Online',
                'kategori' => 'Kehadiran',
                'slug' => 'attendance-online',
                'deskripsi' => 'Informasi kehadiran dan jadwal kerja.',
                'gambar' => 'attendance-online.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Overtime',
                'kategori' => 'Waktu Kerja',
                'slug' => 'overtime',
                'deskripsi' => 'Informasi pencatatan jam kerja lembur.',
                'gambar' => 'overtime.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Performance',
                'kategori' => 'Kinerja',
                'slug' => 'performance',
                'deskripsi' => 'Informasi evaluasi kinerja dan pencapaian.',
                'gambar' => 'performance.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Talent Development',
                'kategori' => 'Pengembangan',
                'slug' => 'talent-development',
                'deskripsi' => 'Informasi pelatihan dan pengembangan kompetensi.',
                'gambar' => 'talent-development.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Internal Career',
                'kategori' => 'Karier',
                'slug' => 'internal-career',
                'deskripsi' => 'Informasi jenjang karier dan pengembangan profesi.',
                'gambar' => 'internal-career.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Manpower Planning',
                'kategori' => 'Perencanaan SDM',
                'slug' => 'manpower-planning',
                'deskripsi' => 'Informasi perencanaan kebutuhan tenaga kerja.',
                'gambar' => 'manpower-planning.jpg',
                'target_pengguna' => 'Human Capital',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Perjanjian Kerja',
                'kategori' => 'Administrasi',
                'slug' => 'perjanjian-kerja',
                'deskripsi' => 'Informasi administrasi dan dokumen ketenagakerjaan.',
                'gambar' => 'perjanjian-kerja.jpg',
                'target_pengguna' => 'Human Capital',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'SO Warehouse',
                'kategori' => 'Operasional',
                'slug' => 'so-warehouse',
                'deskripsi' => 'Informasi simulasi stock opname dan koordinasi operasional.',
                'gambar' => 'so-warehouse.jpg',
                'target_pengguna' => 'Tim Operasional',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Employee Relation',
                'kategori' => 'Hubungan Karyawan',
                'slug' => 'employee-relation',
                'deskripsi' => 'Informasi hubungan kerja dan komunikasi karyawan.',
                'gambar' => 'employee-relation.jpg',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ],
        ]);
    }
}
