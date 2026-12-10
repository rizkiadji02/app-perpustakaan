<?php

namespace Tests\Feature;

use Tests\TestCase;

class BookAuthenticationTest extends TestCase
{
    public function test_guest_is_redirected_to_login_when_opening_books(): void
    {
        $this->get('/books')
            ->assertRedirect(route('login'));
    }
}
