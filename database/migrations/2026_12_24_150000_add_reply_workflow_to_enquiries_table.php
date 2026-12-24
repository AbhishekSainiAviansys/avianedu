<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReplyWorkflowToEnquiriesTable extends Migration
{
    public function up()
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('organization')->nullable();
            $table->string('interest')->nullable();
            $table->string('status', 20)->default('open')->index();
            $table->string('response_subject')->nullable();
            $table->text('response_message')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('closed_at')->nullable();
        });
    }

    public function down()
    {
        // Keep submitted enquiries and saved replies intact on rollback.
    }
}
