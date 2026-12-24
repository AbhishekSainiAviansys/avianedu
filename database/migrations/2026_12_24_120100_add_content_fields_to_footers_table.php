<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContentFieldsToFootersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('footers', 'about_text')) {
            Schema::table('footers', function (Blueprint $table) {
                $table->text('about_text')->nullable();
                $table->string('badge_text')->nullable();
                $table->text('company_links')->nullable();
                $table->text('product_links')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('address')->nullable();
                $table->string('hours')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('youtube_url')->nullable();
                $table->string('facebook_url')->nullable();
                $table->string('instagram_url')->nullable();
                $table->string('terms_url')->nullable();
                $table->string('privacy_url')->nullable();
                $table->string('returns_url')->nullable();
                $table->string('copyright_text')->nullable();
            });
        }
    }

    public function down()
    {
        // Keep stored footer content intact on rollback.
    }
}
