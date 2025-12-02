<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Sino ang in-assign-an (employee)
            $table->foreignId('assigned_to_id')
                  ->nullable()
                  ->after('project_id')
                  ->constrained('users')
                  ->nullOnDelete();

            // Sino ang nag-create ng task (ADMIN / EXEC / PM)
            $table->foreignId('created_by_id')
                  ->nullable()
                  ->after('assigned_to_id')
                  ->constrained('users')
                  ->nullOnDelete();

            // Due date ng task
            $table->date('due_date')
                  ->nullable()
                  ->after('description');

            // priority: low / medium / high
            $table->string('priority')
                  ->default('medium')
                  ->after('status');

            // progress: 0–100 (for future checklist)
            $table->unsignedTinyInteger('progress')
                  ->default(0)
                  ->after('priority');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['assigned_to_id']);
            $table->dropForeign(['created_by_id']);

            $table->dropColumn([
                'assigned_to_id',
                'created_by_id',
                'due_date',
                'priority',
                'progress',
            ]);
        });
    }
};
