<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('tasks', function (Blueprint $table) {
        $table->text('reassignment_notes')->nullable();
        $table->text('reopen_notes')->nullable();
    });
}

public function down()
{
    if (Schema::hasColumn('tasks', 'reassignment_notes')) {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('reassignment_notes');
        });
    }

    if (Schema::hasColumn('tasks', 'reopen_notes')) {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('reopen_notes');
        });
    }
}

};