<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthSweetAlertTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_loads_sweetalert2_and_displays_login_errors_through_shared_config(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('sweetalert2.all.min.js')
            ->assertSee('sibk-sweetalert2.js')
            ->assertSee('validationError');

        $this->from(route('login'))
            ->post(route('login.proses'), [
                'username' => 'tidak-ada',
                'password' => 'salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');
    }

    public function test_successful_login_and_logout_set_sweetalert_messages(): void
    {
        $user = User::create([
            'nama' => 'Penguji SweetAlert',
            'username' => 'penguji-sweetalert',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);

        $this->post(route('login.proses'), [
            'username' => $user->username,
            'password' => 'password-test',
        ])
            ->assertRedirect(route('guru_bk.dashboard'))
            ->assertSessionHas('login_success');

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('landing'))
            ->assertSessionHas('logout_success');
    }
}
