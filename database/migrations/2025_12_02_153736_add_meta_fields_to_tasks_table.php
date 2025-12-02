<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // ⚠️ NOTE:
            // Ginagamit natin ang Schema::hasColumn para hindi mag-throw ng
            // "Duplicate column" kung existing na sa table.

            if (! Schema::hasColumn('tasks', 'assigned_to_id')) {
                $table->unsignedBigInteger('assigned_to_id')
                    ->nullable()
                    ->after('project_id');

                $table->foreign('assigned_to_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('tasks', 'created_by_id')) {
                $table->unsignedBigInteger('created_by_id')
                    ->nullable()
                    ->after('assigned_to_id');

                $table->foreign('created_by_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('tasks', 'priority')) {
                $table->string('priority', 20)
                    ->nullable()
                    ->after('description');
            }

            if (! Schema::hasColumn('tasks', 'due_date')) {
                $table->date('due_date')
                    ->nullable()
                    ->after('priority');
            }

            if (! Schema::hasColumn('tasks', 'progress')) {
                $table->unsignedTinyInteger('progress')
                    ->default(0)
                    ->after('status');
            }
        });
    }

    public function down(): void
    {
        // ⚠️ OPTIONAL:
        // Para hindi aksidenteng madelete yung mga columns na baka galing sa older migrations,
        // iiwan nating empty yung down(). Safe ito sa case mo.
    }
};
