<?php

namespace Tests\Unit;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase;

    public function test_tag_has_fillable_attributes()
    {
        $tag = new Tag([
            'name' => 'Test Tag',
            'slug' => 'test-tag',
        ]);
        $this->assertEquals('Test Tag', $tag->name);
        $this->assertEquals('test-tag', $tag->slug);
    }

    public function test_tag_posts_relationship()
    {
        $tag = new Tag();
        $this->assertTrue(method_exists($tag, 'posts'));
    }
}

