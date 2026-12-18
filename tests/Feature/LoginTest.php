<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function login(string $identitas, string $password, string $role = 'admin')
    {
        return $this->post('/login', [
            'identitas' => $identitas,
            'password' => $password,
            'role' => $role,
        ]);
    }

    public function test_login_is_rate_limited_after_five_failed_attempts_per_normalized_identity(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'email' => 'user@example.com', 'password' => 'password']);

        foreach (['USER@example.com', 'user@example.com', 'User@Example.com', ' user@example.com ', 'user@EXAMPLE.com'] as $identitas) {
            $this->login($identitas, 'salah')->assertSessionHasErrors('identitas');
        }

        $response = $this->login('user@example.com', 'salah');

        $response->assertStatus(429);
        $this->assertGreaterThan(0, (int) $response->headers->get('Retry-After'));
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_role_mismatch_counts_as_a_failed_attempt(): void
    {
        User::factory()->create(['role' => 'admin', 'email' => 'user@example.com', 'password' => 'password']);

        foreach (range(1, 5) as $_) {
            $this->login('user@example.com', 'password', 'mahasiswa')->assertSessionHasErrors('role');
        }

        $this->login('user@example.com', 'password', 'mahasiswa')->assertStatus(429);
        $this->assertGuest();
    }

    public function test_successful_login_clears_failed_attempt_counter(): void
    {
        User::factory()->create(['role' => 'admin', 'email' => 'user@example.com', 'password' => 'password']);

        foreach (range(1, 4) as $_) {
            $this->login('user@example.com', 'salah')->assertSessionHasErrors('identitas');
        }

        $this->login('user@example.com', 'password')->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));

        foreach (range(1, 5) as $_) {
            $this->login('user@example.com', 'salah')->assertSessionHasErrors('identitas');
        }

        $this->login('user@example.com', 'salah')->assertStatus(429);
    }

    public function test_mahasiswa_can_still_login_with_email_and_nim(): void
    {
        $mahasiswa = Mahasiswa::factory()->create();
        $email = $mahasiswa->user->email;

        $this->login($email, 'password', 'mahasiswa')->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($mahasiswa->user);

        $this->post('/logout');

        $this->login($mahasiswa->nim, 'password', 'mahasiswa')->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($mahasiswa->user);
    }
}
