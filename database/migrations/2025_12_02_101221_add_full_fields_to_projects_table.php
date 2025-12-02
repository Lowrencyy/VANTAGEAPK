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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();

            // PM
            $table->unsignedBigInteger('project_manager_id')->nullable();

            // Dates
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();

            // Status
            $table->string('status')->default('planning'); // planning, ongoing, paused, completed

            // Finance
            $table->decimal('total_price', 15, 2)->nullable();
            $table->decimal('total_expenses', 15, 2)->default(0);
            $table->decimal('client_paid', 15, 2)->default(0);

            // Progress + audit
            $table->unsignedTinyInteger('progress')->default(0); // 0–100
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
