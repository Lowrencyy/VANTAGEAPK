<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('projects', function (Blueprint $table) {
        $table->string('downpayment_receipt_path')->nullable();
        $table->string('fullpayment_receipt_path')->nullable();
    });
}

public function down()
{
    Schema::table('projects', function (Blueprint $table) {
        $table->dropColumn(['downpayment_receipt_path', 'fullpayment_receipt_path']);
    });
}
};
