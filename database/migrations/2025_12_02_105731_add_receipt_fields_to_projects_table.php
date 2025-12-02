<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('downpayment_receipt_path')->nullable()->after('total_expenses');
            $table->string('fullpayment_receipt_path')->nullable()->after('downpayment_receipt_path');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['downpayment_receipt_path', 'fullpayment_receipt_path']);
        });
    }
};
