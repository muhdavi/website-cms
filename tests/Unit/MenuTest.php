<?php

namespace Tests\Unit;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_has_fillable_attributes()
    {
        $menu = new Menu([
            'name' => 'Test Menu',
            'url' => '/test',
        ]);
        $this->assertEquals('Test Menu', $menu->name);
        $this->assertEquals('/test', $menu->url);
    }
}

