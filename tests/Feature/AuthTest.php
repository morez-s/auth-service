<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        // Create a test user
        $this->user = User::factory()->create([
            'mobile' => '09123456789',
            'password' => bcrypt('123456'),
        ]);
    }

    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        $response = $this->postJson('/api/auth/login', [
            'mobile' => '09123456789',
            'password' => '123456',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'successful',
                     'status_code',
                     'message',
                     'data' => ['token'],
                     'pagination',
                     'server_time'
                 ]);
    }

    /** @test */
    public function user_cannot_login_with_invalid_password()
    {
        $response = $this->postJson('/api/auth/login', [
            'mobile' => '09123456789',
            'password' => '1234567',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['mobile'], 'data');
    }

    /** @test */
    public function login_requires_mobile_and_password()
    {
        $response = $this->postJson('/api/auth/login', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['mobile'], 'data');
    }

    /** @test */
    public function authenticated_user_can_logout()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/auth/logout');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'successful',
                     'status_code',
                     'message',
                     'data',
                     'pagination',
                     'server_time'
                 ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_logout()
    {
        $response = $this->postJson('/api/auth/logout');

        $response->assertStatus(401)
                 ->assertUnauthorized();
    }
}
