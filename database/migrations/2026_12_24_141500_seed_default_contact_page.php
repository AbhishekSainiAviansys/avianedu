<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class SeedDefaultContactPage extends Migration
{
    public function up()
    {
        if (!DB::table('contact_pages')->where('page_key', 'contact')->exists()) {
            DB::table('contact_pages')->insert([
                'page_key' => 'contact',
                'title' => 'Contact AvianEdu',
                'body' => 'Talk to our team about study materials, mock papers, test series, or institutional learning resources. We are happy to help students, educators, and schools find the right resources.',
                'extra_value' => null,
                'email' => 'contact@aviansys-tech.com',
                'phone' => '+91 86301 72681',
                'address' => 'Aviansys Technologies, India',
                'hours' => 'Mon–Sat, 9:30 am–6:30 pm IST',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        // Keep the editable contact content intact if migrations are rolled back.
    }
}
