<?php

namespace Tests\Feature;

use App\Models\HomePage;
use App\Models\HomePageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_section_creation()
    {
        $homePage = HomePage::factory()->create();

        $section = HomePageSection::create([
            'home_page_id' => $homePage->id,
            'section_key' => 'advertisement',
            'title' => 'Sponsored Section',
            'html_content' => '<div>Advertisement content</div>',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $this->assertNotNull($section->id);
        $this->assertEquals('advertisement', $section->section_key);
        $this->assertEquals('Sponsored Section', $section->title);
    }

    public function test_homepage_section_visibility_toggle()
    {
        $homePage = HomePage::factory()->create();
        $section = HomePageSection::factory()->create([
            'home_page_id' => $homePage->id,
            'is_visible' => true,
        ]);

        $this->assertTrue($section->is_visible);

        $section->is_visible = false;
        $section->save();

        $this->assertFalse(HomePageSection::find($section->id)->is_visible);
    }

    public function test_active_homepage_sections()
    {
        $homePage = HomePage::factory()->active()->create();

        $visibleSection = HomePageSection::create([
            'home_page_id' => $homePage->id,
            'section_key' => 'advertisement',
            'title' => 'Advertisement',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $hiddenSection = HomePageSection::create([
            'home_page_id' => $homePage->id,
            'section_key' => 'hero',
            'title' => 'Hero',
            'is_visible' => false,
            'sort_order' => 0,
        ]);

        $sections = $homePage->sections()->where('is_visible', true)->get();

        $this->assertCount(1, $sections);
        $this->assertContains($visibleSection, $sections);
    }
}
