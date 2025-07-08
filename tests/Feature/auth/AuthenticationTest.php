<?php

namespace Tests\Feature\auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /** 
     * Test successful login returns token.
     */
    public function test_user_can_login_and_receive_token()
    {
     $user = User::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $response = $this->postJson(route('login'), [
        'email' => $user->email,
        'password' => 'password123',
    ]);

$response->assertJsonStructure([
    'user' => [
        'id',
        'name',
        'email',
    ],
    'token',
]);
    }

    /**
     * Test login fails with invalid credentials.
     */
    public function test_login_fails_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test user can logout and token is revoked.
     */
    public function test_user_can_logout_and_token_is_revoked()
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

     
        $response = $this->withHeaders([
            'Authorization' => "Bearer $token",
        ])->postJson('/api/logout');

        $response->assertStatus(200);

 
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,

        ]);
    }
    
}
