<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
{
    Schema::table('tasks', function (Blueprint $table) {

        if (!Schema::hasColumn('tasks', 'reopened_by_id')) {
            $table->foreignId('reopened_by_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        }

        if (!Schema::hasColumn('tasks', 'reopened_at')) {
            $table->timestamp('reopened_at')->nullable();
        }

    });
}
  public function down(): void
{
    Schema::table('tasks', function (Blueprint $table) {
        if (Schema::hasColumn('tasks', 'reopened_by_id')) {
            $table->dropForeign(['reopened_by_id']);
            $table->dropColumn('reopened_by_id');
        }

        if (Schema::hasColumn('tasks', 'reopened_at')) {
            $table->dropColumn('reopened_at');
        }
    });
}

};
