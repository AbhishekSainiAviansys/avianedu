<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateWebsitePagesTable extends Migration
{
    public function up()
    {
        Schema::create('website_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 80)->unique();
            $table->string('title')->nullable();
            $table->longText('body')->nullable();
            $table->string('extra_value')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('hours')->nullable();
            $table->timestamps();
        });

        $now = now();
        $pages = [
            ['page_key' => 'about-us', 'body' => 'AvianEdu creates research-led learning resources for students, educators, and institutions. Our study materials and mock papers are designed to make exam preparation clear, practical, and accessible.', 'extra_value' => 'A venture of Aviansys Technologies'],
            ['page_key' => 'services', 'title' => 'Learning resources and assessment services', 'body' => 'Explore curriculum-aligned study material, exam-focused mock papers, educator resources, content licensing, and assessment consulting for schools and learning organisations.'],
            ['page_key' => 'contact-us', 'email' => 'contact@aviansys-tech.com', 'phone' => '+91 86301 72681', 'address' => 'Aviansys Technologies, India', 'hours' => 'Mon–Sat, 9:30 am–6:30 pm IST'],
            ['page_key' => 'what-we-make', 'title' => 'Study resources built for confident learning', 'body' => 'Browse printable workbooks, chapter-wise practice, revision notes, mock examination papers, and digital test series for school learners and competitive exam candidates.'],
            ['page_key' => 'study-material-workbooks', 'title' => 'Study Material & Workbooks', 'body' => 'Structured, class-wise workbooks and study packs with topic summaries, worked examples, practice exercises, and revision support. Select resources by class, subject, board, and learning goal.'],
            ['page_key' => 'mock-papers-test-series', 'title' => 'Mock Papers & Test Series', 'body' => 'Timed mock papers and test series help learners practise exam formats, check answers, identify knowledge gaps, and build confidence before test day.'],
            ['page_key' => 'content-licensing', 'title' => 'Content licensing for educators', 'body' => 'Schools, publishers, and online educators can enquire about licensing selected AvianEdu learning content for approved teaching and distribution programmes.'],
            ['page_key' => 'assessment-consulting', 'title' => 'Assessment consulting', 'body' => 'We help learning teams plan assessments, map question banks to outcomes, improve test structure, and build practical review workflows.'],
            ['page_key' => 'terms-conditions', 'body' => 'Purchases provide access to the digital or physical learning resource described on its product page. Digital resources are for the purchaser’s personal or approved classroom use and may not be redistributed without written permission. Contact support for help with orders or access.'],
            ['page_key' => 'privacy-policy', 'body' => 'AvianEdu uses account and order information to provide learning resources, process purchases, support customers, and maintain site security. We do not sell personal information. Contact us to request access, correction, or deletion where applicable.'],
            ['page_key' => 'return-policy', 'body' => 'Please contact support if an order is incorrect, duplicated, or a digital resource cannot be accessed. Because digital products may be delivered immediately, refund requests are reviewed individually; eligible physical-item returns must be unused and requested promptly after delivery.'],
        ];

        foreach ($pages as $page) {
            DB::table('website_pages')->insert(array_merge([
                'title' => null, 'body' => null, 'extra_value' => null,
                'email' => null, 'phone' => null, 'address' => null, 'hours' => null,
                'created_at' => $now, 'updated_at' => $now,
            ], $page));
        }
    }

    public function down()
    {
        Schema::dropIfExists('website_pages');
    }
}
