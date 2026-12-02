<?php

namespace Tests\Feature;

use App\Models\TemplateWhatsapp;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class WhatsAppTemplateRoutesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guru_bk_template_and_send_routes_are_registered_and_protected(): void
    {
        $routeNames = [
            'guru_bk.template_whatsapp.index',
            'guru_bk.template_whatsapp.store',
            'guru_bk.template_whatsapp.update',
            'guru_bk.template_whatsapp.default',
            'guru_bk.template_whatsapp.destroy',
            'guru_bk.whatsapp',
        ];

        foreach ($routeNames as $routeName) {
            $this->assertTrue(Route::has($routeName), "Route {$routeName} tidak terdaftar.");

            $middleware = Route::getRoutes()->getByName($routeName)->gatherMiddleware();
            $this->assertContains('auth', $middleware);
            $this->assertContains('role:guru_bk', $middleware);
        }
    }

    public function test_guru_bk_can_create_a_private_default_template(): void
    {
        $guru = $this->createGuru('guru-template-1');

        $response = $this->actingAs($guru)->post(
            route('guru_bk.template_whatsapp.store'),
            [
                'nama_template' => 'Pemberitahuan Orang Tua',
                'isi_pesan' => 'Yth. orang tua {nama_siswa}, status: {status}.',
                'is_default' => '1',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('template_whatsapp', [
            'id_guru_bk' => $guru->id,
            'nama_template' => 'Pemberitahuan Orang Tua',
            'is_default' => true,
        ]);
    }

    public function test_guru_bk_cannot_edit_another_gurus_template(): void
    {
        $owner = $this->createGuru('guru-template-owner');
        $otherGuru = $this->createGuru('guru-template-other');

        $template = TemplateWhatsapp::create([
            'id_guru_bk' => $owner->id,
            'nama_template' => 'Template Privat',
            'isi_pesan' => 'Pesan milik guru pertama.',
            'is_default' => true,
        ]);

        $response = $this->actingAs($otherGuru)->put(
            route('guru_bk.template_whatsapp.update', $template->id_template),
            [
                'nama_template' => 'Diubah Guru Lain',
                'isi_pesan' => 'Tidak boleh tersimpan.',
                'is_default' => '0',
            ]
        );

        $response->assertNotFound();
        $this->assertDatabaseMissing('template_whatsapp', [
            'id_template' => $template->id_template,
            'nama_template' => 'Diubah Guru Lain',
        ]);
    }

    private function createGuru(string $username): User
    {
        return User::create([
            'nama' => 'Guru BK Penguji',
            'username' => $username,
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);
    }
}
