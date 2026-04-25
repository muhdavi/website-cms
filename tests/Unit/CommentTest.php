<?php

namespace Tests\Unit;

use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_has_fillable_attributes()
    {
        $comment = new Comment([
            'post_id' => 1,
            'name' => 'Test Name',
            'email' => 'test@example.com',
            'comment' => 'Test comment',
        ]);
        $this->assertEquals('Test Name', $comment->name);
        $this->assertEquals('test@example.com', $comment->email);
        $this->assertEquals('Test comment', $comment->comment);
    }

    public function test_comment_createAt_accessor()
    {
        $comment = new Comment(['createAt' => now()]);
        $this->assertTrue(method_exists($comment, 'createAt'));
    }
}

