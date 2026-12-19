<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('credentials')) {
            Schema::create('credentials', function (Blueprint $table) {
                $table->id();
                $table->string('title', 120);
                $table->string('public', 255)->nullable();
                $table->text('private')->nullable();
                $table->text('api')->nullable();
                $table->text('desc')->nullable();
                $table->string('status', 20)->default('Active')->index();
                $table->timestamps();
            });
        }

        Schema::create('home_page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_page_id')->constrained('home_pages')->cascadeOnDelete();
            $table->string('section_key', 120);
            $table->string('title', 160);
            $table->longText('html_content');
            $table->boolean('is_visible')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
            $table->unique(['home_page_id', 'section_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_sections');
        Schema::dropIfExists('credentials');
    }
};
