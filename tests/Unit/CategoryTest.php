<?php

namespace Tests\Unit;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_has_fillable_attributes()
    {
        $category = Category::factory()->make(['image' => 'test.jpg']);
        $this->assertStringContainsString('storage/categories/test.jpg', $category->image);
    }

    public function test_category_posts_relationship()
    {
        $category = Category::factory()->create();
        $this->assertTrue(method_exists($category, 'posts'));
    }

    public function test_category_image_accessor_returns_url()
    {
        $category = new Category(['image' => 'test.jpg']);
        $this->assertStringContainsString('storage/categories/test.jpg', $category->image);
    }
}
