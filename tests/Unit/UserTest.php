<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_fillable_attributes()
    {
        $user = new User([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret',
        ]);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
    }

    public function test_user_posts_relationship()
    {
        $user = new User();
        $this->assertTrue(method_exists($user, 'posts'));
    }

    public function test_jwt_methods_exist()
    {
        $user = new User();
        $this->assertTrue(method_exists($user, 'getJWTIdentifier'));
        $this->assertTrue(method_exists($user, 'getJWTCustomClaims'));
    }
}

