<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('AvianEdu');
            $table->text('header_text')->nullable();
            $table->text('footer_text')->nullable();
            $table->string('site_logo')->default('img/logo.svg');
            $table->string('primary_color')->default('#3b82f6');
            $table->string('heading1_color')->default('#1e293b');
            $table->string('heading2_color')->default('#3b82f6');
            $table->string('paragraph_color')->default('#64748b');
            $table->json('hide_sections')->default('[]');
            $table->boolean('email_notification')->default(true);
            $table->string('razorpay_status')->default('inactive')->nullable();
            $table->string('theme_mode')->default('light')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('site_settings');
    }
}
