<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Employee identity
            $table->string('first_name')->after('id');
            $table->string('last_name')->after('first_name');

            // Org info
            $table->string('department')->nullable()->after('last_name');
            $table->string('position')->nullable()->after('department');

            // Join date auto upon creation (DB side default)
            $table->date('join_date')->default(DB::raw('CURRENT_DATE'))->after('position');

            // Employment type
            $table->enum('employment_type', ['regular', 'part_time'])
                  ->default('regular')
                  ->after('join_date');

            // Location (ex: site/city)
            $table->string('location')->nullable()->after('employment_type');

            // Work location dropdown
            $table->enum('work_location', ['work_from_home', 'hybrid', 'on_site'])
                  ->default('work_from_home')
                  ->after('location');

            // Shift schedule (pwede string muna)
            $table->string('shift_schedule')->nullable()->after('work_location');

            // Reporting To (assign later)
            $table->foreignId('reporting_to_user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->after('shift_schedule');

            // Team (assign later) - integer muna
            $table->unsignedBigInteger('team_id')->nullable()->after('reporting_to_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reporting_to_user_id');
            $table->dropColumn([
                'first_name','last_name','department','position','join_date',
                'employment_type','location','work_location','shift_schedule','team_id'
            ]);
        });
    }
};
