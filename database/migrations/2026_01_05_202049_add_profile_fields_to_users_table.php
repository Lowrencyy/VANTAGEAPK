<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // ✅ personal info
            if (!Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name')->nullable()->after('first_name');
            }
            if (!Schema::hasColumn('users', 'birthday')) {
                $table->date('birthday')->nullable()->after('last_name');
            }
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 20)->nullable()->after('birthday');
            }
            if (!Schema::hasColumn('users', 'marital_status')) {
                $table->string('marital_status', 20)->nullable()->after('gender');
            }
            if (!Schema::hasColumn('users', 'nationality')) {
                $table->string('nationality', 100)->nullable()->after('marital_status');
            }
            if (!Schema::hasColumn('users', 'blood_type')) {
                $table->string('blood_type', 5)->nullable()->after('nationality');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable()->after('blood_type');
            }

            // ✅ photo
            if (!Schema::hasColumn('users', 'profile_photo')) {
                $table->string('profile_photo')->nullable()->after('address');
            }

            // ✅ socials
            if (!Schema::hasColumn('users', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable()->after('profile_photo');
            }
            if (!Schema::hasColumn('users', 'teams_url')) {
                $table->string('teams_url')->nullable()->after('linkedin_url');
            }
            if (!Schema::hasColumn('users', 'whatsapp')) {
                $table->string('whatsapp')->nullable()->after('teams_url');
            }
            if (!Schema::hasColumn('users', 'telegram')) {
                $table->string('telegram')->nullable()->after('whatsapp');
            }

            // ✅ JSON columns
            if (!Schema::hasColumn('users', 'skills_expertise')) {
                $table->json('skills_expertise')->nullable()->after('telegram');
            }
            if (!Schema::hasColumn('users', 'technologies_tools')) {
                $table->json('technologies_tools')->nullable()->after('skills_expertise');
            }
            if (!Schema::hasColumn('users', 'work_experiences')) {
                $table->json('work_experiences')->nullable()->after('technologies_tools');
            }
            if (!Schema::hasColumn('users', 'emergency_contact')) {
                $table->json('emergency_contact')->nullable()->after('work_experiences');
            }

            // ✅ reporting_to_user_id column
            if (!Schema::hasColumn('users', 'reporting_to_user_id')) {
                $table->unsignedBigInteger('reporting_to_user_id')->nullable()->after('emergency_contact');
            }
        });

        // ✅ Foreign key (separate) - safe add
        Schema::table('users', function (Blueprint $table) {

            // ONLY add FK if column exists
            if (Schema::hasColumn('users', 'reporting_to_user_id')) {

                // ✅ remove old FK/index if exists (avoid errno 121)
                try { $table->dropForeign('users_reporting_to_user_id_foreign'); } catch (\Throwable $e) {}
                try { $table->dropIndex('users_reporting_to_user_id_foreign'); } catch (\Throwable $e) {}

                // ✅ add FK with explicit name (safe)
                $table->foreign('reporting_to_user_id', 'fk_users_reporting_to_user')
                      ->references('id')->on('users')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // drop FK first
            try { $table->dropForeign('fk_users_reporting_to_user'); } catch (\Throwable $e) {}
            try { $table->dropForeign('users_reporting_to_user_id_foreign'); } catch (\Throwable $e) {}

            foreach ([
                'first_name','last_name','birthday','gender','marital_status',
                'nationality','blood_type','address','profile_photo',
                'linkedin_url','teams_url','whatsapp','telegram',
                'skills_expertise','technologies_tools','work_experiences','emergency_contact',
                'reporting_to_user_id'
            ] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
