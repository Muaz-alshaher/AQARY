<?php

namespace Tests\Feature\Api\V1;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_index_returns_paginated_list()
    {
        User::factory()->count(15)->create();

        $response = $this->getJson('/api/v1/users');

        $response->assertStatus(200)
                 ->assertHeader('X-API-Version', 'v1')
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id','name','email']
                     ],
                     'links',
                     'meta',
                 ]);
    }

    public function test_users_show_returns_user()
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200)
                 ->assertHeader('X-API-Version', 'v1')
                 ->assertJson([
                     'id' => $user->id,
                     'name' => $user->name,
                     'email' => $user->email,
                 ]);
    }
}
