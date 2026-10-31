<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_form_shows_logged_in_clerk_without_a_clerk_dropdown(): void
    {
        $user = User::factory()->create([
            'name' => 'Petugas Uji',
            'role' => 'petugas',
        ]);

        $this->actingAs($user)
            ->get(route('loans.create'))
            ->assertOk()
            ->assertSee('Petugas Uji')
            ->assertSee('Petugas')
            ->assertDontSee('name="user_id"', false)
            ->assertDontSee('<select name="user_id"', false);
    }
}
