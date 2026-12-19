<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name', 'header_text', 'footer_text', 
        'site_logo', 'primary_color', 'heading1_color',
        'heading2_color', 'paragraph_color', 'hide_sections',
        'email_notification', 'notification_email', 'razorpay_status', 'theme_mode',
        'color_mode', 'gradient_start', 'gradient_end'
    ];

    protected $casts = [
        'hide_sections' => 'json',
        'email_notification' => 'boolean',
    ];

    public static function get(): self
    {
        return self::firstOrCreate([]);
    }

    public function getPrimaryColorAttribute($value): string
    {
        return $this->withHash($value);
    }

    public function setPrimaryColorAttribute($value): void
    {
        $this->attributes['primary_color'] = ltrim($value, '#');
    }

    public function getHeading1ColorAttribute($value): string
    {
        return $this->withHash($value);
    }

    public function setHeading1ColorAttribute($value): void
    {
        $this->attributes['heading1_color'] = ltrim($value, '#');
    }

    public function getHeading2ColorAttribute($value): string
    {
        return $this->withHash($value);
    }

    public function setHeading2ColorAttribute($value): void
    {
        $this->attributes['heading2_color'] = ltrim($value, '#');
    }

    public function getParagraphColorAttribute($value): string
    {
        return $this->withHash($value);
    }

    public function setParagraphColorAttribute($value): void
    {
        $this->attributes['paragraph_color'] = ltrim($value, '#');
    }

    private function withHash($value): string
    {
        $value = (string) $value;

        return substr($value, 0, 1) === '#' ? $value : '#'.$value;
    }
}
