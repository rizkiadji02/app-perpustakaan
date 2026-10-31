<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_requires_authentication_and_shows_current_user_details(): void
    {
        $this->get(route('profile.show'))
            ->assertRedirect(route('login'));

        $user = User::factory()->create([
            'name' => 'Petugas Profil',
            'email' => 'petugas@example.com',
            'role' => 'petugas',
        ]);

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Petugas Profil')
            ->assertSee('petugas@example.com')
            ->assertSee('Petugas')
            ->assertSee('Profil');
    }

    public function test_user_can_change_password_with_the_correct_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('success', 'Password berhasil diperbarui.');

        $user->refresh();
        $this->assertTrue(Hash::check('password-baru-123', $user->password));
        $this->assertFalse(Hash::check('password-lama', $user->password));
    }

    public function test_password_change_rejects_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->from(route('profile.show'))
            ->put(route('profile.password.update'), [
                'current_password' => 'salah',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHasErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_password_change_requires_minimum_length_and_matching_confirmation(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrors(['password']);

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }
}
