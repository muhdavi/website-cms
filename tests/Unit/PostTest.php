<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_has_fillable_attributes()
    {
        $post = Post::factory()->make(['image' => 'test.jpg']);
        $this->assertStringContainsString('storage/posts/test.jpg', $post->image);
    }

    public function test_post_relationships_exist()
    {
        $post = new Post();
        $this->assertTrue(method_exists($post, 'category'));
        $this->assertTrue(method_exists($post, 'user'));
        $this->assertTrue(method_exists($post, 'comments'));
        $this->assertTrue(method_exists($post, 'tags'));
    }

    public function test_post_image_accessor_returns_url()
    {
        $post = new Post(['image' => 'test.jpg']);
        $this->assertStringContainsString('storage/posts/test.jpg', $post->image);
    }
}
