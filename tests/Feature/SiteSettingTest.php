<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_setting_has_default_values()
    {
        $setting = SiteSetting::firstOrCreate([]);

        $this->assertNotNull($setting->site_name);
        $this->assertNotNull($setting->theme_mode);
        $this->assertNotNull($setting->color_mode);
    }

    public function test_hide_sections_json_field()
    {
        $setting = SiteSetting::firstOrCreate(['hide_sections' => ['hero', 'advertisement']]);

        $this->assertIsArray($setting->hide_sections);
        $this->assertContains('hero', $setting->hide_sections);
        $this->assertContains('advertisement', $setting->hide_sections);
    }

    public function test_site_setting_can_be_updated()
    {
        $setting = SiteSetting::firstOrCreate([]);

        $setting->site_name = 'Test School';
        $setting->theme_mode = 'dark';
        $setting->color_mode = 'gradient';
        $setting->primary_color = '#ff0000';

        $setting->save();

        $this->assertEquals('Test School', $setting->site_name);
        $this->assertEquals('dark', $setting->theme_mode);
    }
}
