<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class ApiSmokeTest extends TestCase
{
 use RefreshDatabase;
 public function test_register_login_and_protected_profile(): void
 {
   $this->postJson('/api/auth/register',['name'=>'Budi','email'=>'budi@example.com','password'=>'password123'])->assertCreated();
   $this->postJson('/api/auth/register',['name'=>'Budi','email'=>'budi@example.com','password'=>'password123'])->assertStatus(409);
   $this->getJson('/api/auth/me')->assertUnauthorized();
   $token=$this->postJson('/api/auth/login',['email'=>'budi@example.com','password'=>'password123'])->assertOk()->json('access_token');
   $this->withToken($token)->getJson('/api/auth/me')->assertOk();
   $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
   $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
 }
}
