<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
{
    Schema::table('tasks', function (Blueprint $table) {
        $table->unsignedBigInteger('created_by')->nullable()->after('assigned_to_id');
        $table->unsignedBigInteger('approved_by')->nullable()->after('created_by');
        $table->timestamp('started_at')->nullable()->after('due_date');
        $table->timestamp('approved_at')->nullable()->after('started_at');

        $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::table('tasks', function (Blueprint $table) {
        $table->dropForeign(['created_by']);
        $table->dropForeign(['approved_by']);

        $table->dropColumn(['created_by', 'approved_by', 'started_at', 'approved_at']);
    });
}

};
