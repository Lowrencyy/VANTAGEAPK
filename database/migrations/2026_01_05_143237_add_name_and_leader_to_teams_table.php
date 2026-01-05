<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {

            // add name if missing
            if (!Schema::hasColumn('teams', 'name')) {
                $table->string('name')->after('department_id');
            }

            // add leader_user_id if missing
            if (!Schema::hasColumn('teams', 'leader_user_id')) {
                $table->foreignId('leader_user_id')
                    ->nullable()
                    ->after('name')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            if (Schema::hasColumn('teams', 'leader_user_id')) {
                $table->dropConstrainedForeignId('leader_user_id');
            }
            if (Schema::hasColumn('teams', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
