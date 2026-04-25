<?php

namespace Tests\Unit;

use App\Models\Slider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SliderTest extends TestCase
{
    use RefreshDatabase;

    public function test_slider_has_fillable_attributes()
    {
        $slider = Slider::factory()->make(['image' => 'slider.jpg']);
        $this->assertStringContainsString('storage/sliders/slider.jpg', $slider->image);
    }

    public function test_slider_image_accessor_returns_url()
    {
        $slider = new Slider(['image' => 'slider.jpg']);
        $this->assertStringContainsString('storage/sliders/slider.jpg', $slider->image);
    }
}
