<?php

namespace Tests\Feature;

use App\Models\LayananHumanCapital;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@alfamart.test',
            'password' => 'secret123',
        ]);
    }

    public function test_public_home_and_detail_pages_render_without_errors(): void
    {
        $layananUtama = LayananHumanCapital::create([
            'nama_layanan' => 'Employee Profile',
            'kategori' => 'Administrasi',
            'slug' => 'employee-profile',
            'deskripsi' => 'Informasi profil karyawan.',
            'gambar' => 'employee-profile.jpg',
            'target_pengguna' => 'Karyawan',
            'status' => 'Aktif',
        ]);

        LayananHumanCapital::create([
            'nama_layanan' => 'Attendance Online',
            'kategori' => 'Kehadiran',
            'slug' => 'attendance-online',
            'deskripsi' => 'Informasi kehadiran kerja.',
            'gambar' => null,
            'target_pengguna' => 'Karyawan',
            'status' => 'Aktif',
        ]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Employee Profile')
            ->assertSee('Attendance Online');

        $this->get(route('layanan.detail', ['slug' => $layananUtama->slug]))
            ->assertStatus(200)
            ->assertSee('Employee Profile')
            ->assertSee('Layanan Lainnya')
            ->assertSee('Attendance Online');
    }

    public function test_admin_authentication_and_protected_routes(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $admin = $this->createAdminUser();

        $this->post(route('admin.authenticate'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.authenticate'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Selamat Datang di Admin Panel');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_layanan_crud_without_image_and_pdf_export(): void
    {
        Storage::fake('public');
        $admin = $this->createAdminUser();

        $session = [
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
        ];

        $this->withSession($session)
            ->get(route('admin.layanan.index'))
            ->assertStatus(200);

        $this->withSession($session)
            ->post(route('admin.layanan.store'), [
                'nama_layanan' => 'Layanan Tanpa Gambar',
                'kategori' => 'Operasional',
                'deskripsi' => 'Deskripsi layanan baru.',
                'target_pengguna' => 'Karyawan',
                'status' => 'Aktif',
            ])
            ->assertRedirect(route('admin.layanan.index'));

        $layanan = LayananHumanCapital::where('slug', 'layanan-tanpa-gambar')->first();
        $this->assertNotNull($layanan);
        $this->assertNull($layanan->gambar);

        $this->withSession($session)
            ->get(route('admin.layanan.edit', $layanan))
            ->assertStatus(200);

        $this->withSession($session)
            ->put(route('admin.layanan.update', $layanan), [
                'nama_layanan' => 'Layanan Diperbarui',
                'kategori' => 'Operasional',
                'slug' => 'layanan-diperbarui',
                'deskripsi' => 'Deskripsi diperbarui.',
                'target_pengguna' => 'Karyawan',
                'status' => 'Nonaktif',
                'gambar' => UploadedFile::fake()->image('layanan.jpg'),
            ])
            ->assertRedirect(route('admin.layanan.index'));

        $layanan->refresh();
        $this->assertSame('Layanan Diperbarui', $layanan->nama_layanan);
        $this->assertNotNull($layanan->gambar);
        Storage::disk('public')->assertExists($layanan->gambar);

        $this->withSession($session)
            ->get(route('admin.layanan.pdf'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');

        $this->withSession($session)
            ->delete(route('admin.layanan.destroy', $layanan))
            ->assertRedirect(route('admin.layanan.index'));

        $this->assertDatabaseMissing('layanan_human_capitals', ['id' => $layanan->id]);
    }

    public function test_admin_projects_and_users_crud(): void
    {
        $admin = $this->createAdminUser();
        $session = [
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
        ];

        $this->withSession($session)
            ->post(route('admin.projects.store'), [
                'title' => 'Portal HC Upgrade',
                'description' => 'Upgrade portal internal.',
                'teknologi' => 'Laravel, Bootstrap',
                'status' => 'In Progress',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::firstOrFail();

        $this->withSession($session)
            ->get(route('admin.projects.edit', $project))
            ->assertStatus(200);

        $this->withSession($session)
            ->put(route('admin.projects.update', $project), [
                'title' => 'Portal HC Upgrade v2',
                'description' => 'Selesai dikerjakan.',
                'teknologi' => 'Laravel 13',
                'status' => 'Selesai',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->withSession($session)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        // Self-delete should be blocked with error flash
        $this->withSession($session)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->withSession($session)
            ->post(route('admin.users.store'), [
                'name' => 'Staff HC',
                'email' => 'staff@alfamart.test',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $staff = User::where('email', 'staff@alfamart.test')->firstOrFail();

        $this->withSession($session)
            ->get(route('admin.users.edit', $staff))
            ->assertStatus(200);

        $this->withSession($session)
            ->delete(route('admin.users.destroy', $staff))
            ->assertRedirect(route('admin.users.index'));
    }
}
