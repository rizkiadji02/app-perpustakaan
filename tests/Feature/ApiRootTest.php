<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiRootTest extends TestCase
{
    public function test_api_root_returns_api_status_and_available_endpoints(): void
    {
        $this->getJson('/api')
            ->assertOk()
            ->assertJsonPath('message', 'API Perpustakaan aktif.')
            ->assertJsonPath('endpoints.books', '/api/books')
            ->assertJsonPath('endpoints.members', '/api/members')
            ->assertJsonPath('endpoints.loans', '/api/loans')
            ->assertJsonPath('endpoints.stats', '/api/stats');
    }
}
