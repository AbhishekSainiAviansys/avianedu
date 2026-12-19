<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->string('class_name')->nullable()->after('type')->index();
            $table->string('subject_name')->nullable()->after('class_name')->index();
            $table->string('title')->nullable()->after('subject_name');
            $table->text('description')->nullable()->after('title');
            $table->unsignedInteger('downloads')->default(0)->after('price');
            $table->decimal('rating', 3, 2)->default(0)->after('downloads');
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn(['class_name', 'subject_name', 'title', 'description', 'downloads', 'rating']);
        });
    }
};
