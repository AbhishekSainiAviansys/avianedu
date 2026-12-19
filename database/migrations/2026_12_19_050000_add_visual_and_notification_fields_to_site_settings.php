<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'site_name')) $table->string('site_name')->default('AvianEdu');
            if (!Schema::hasColumn('site_settings', 'header_text')) $table->text('header_text')->nullable();
            if (!Schema::hasColumn('site_settings', 'footer_text')) $table->text('footer_text')->nullable();
            if (!Schema::hasColumn('site_settings', 'site_logo')) $table->string('site_logo')->default('img/logo.svg');
            if (!Schema::hasColumn('site_settings', 'primary_color')) $table->string('primary_color', 7)->default('3b82f6');
            if (!Schema::hasColumn('site_settings', 'heading1_color')) $table->string('heading1_color', 7)->default('1e293b');
            if (!Schema::hasColumn('site_settings', 'heading2_color')) $table->string('heading2_color', 7)->default('3b82f6');
            if (!Schema::hasColumn('site_settings', 'paragraph_color')) $table->string('paragraph_color', 7)->default('64748b');
            if (!Schema::hasColumn('site_settings', 'hide_sections')) $table->text('hide_sections')->nullable();
            if (!Schema::hasColumn('site_settings', 'email_notification')) $table->boolean('email_notification')->default(true);
            if (!Schema::hasColumn('site_settings', 'razorpay_status')) $table->string('razorpay_status', 20)->default('inactive');
            if (!Schema::hasColumn('site_settings', 'theme_mode')) $table->string('theme_mode', 20)->default('light');
            if (!Schema::hasColumn('site_settings', 'notification_email')) {
                $table->string('notification_email', 160)->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'color_mode')) {
                $table->string('color_mode', 20)->default('solid');
            }
            if (!Schema::hasColumn('site_settings', 'gradient_start')) {
                $table->string('gradient_start', 7)->default('#0ea5e9');
            }
            if (!Schema::hasColumn('site_settings', 'gradient_end')) {
                $table->string('gradient_end', 7)->default('#2563eb');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (['notification_email', 'color_mode', 'gradient_start', 'gradient_end'] as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
