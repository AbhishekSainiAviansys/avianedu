<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('content_id')->unique()->comment('Business identifier e.g. MAT-001, MCK-001');
            $table->enum('type', ['material', 'mock'])->comment('material or mock test');
            $table->enum('buy_status', ['free', 'paid'])->comment('Free or Paid');
            $table->longText('preview_page_html')->nullable()->comment('Preview/sample pages HTML');
            $table->longText('complete_html')->comment('Full book HTML');
            $table->decimal('price', 10, 2)->default(0)->comment('Only relevant when buy_status = paid');
            $table->enum('status', ['active', 'deleted', 'hold', 'development'])->default('development');
            $table->foreignId('added_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('update_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('type');
            $table->index('buy_status');
            $table->index('status');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
