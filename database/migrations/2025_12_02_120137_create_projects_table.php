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

            // Relations to users
            $table->foreignId('project_manager_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Dates
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();

            // Status
            $table->string('status')->default('planning');

            // Money
            $table->decimal('total_price', 14, 2)->default(0);
            $table->decimal('total_expenses', 14, 2)->default(0);
            $table->decimal('client_paid', 14, 2)->default(0);

            // Progress (0–100)
            $table->decimal('progress', 5, 2)->default(0);

            // Receipts (paths, nullable)
            $table->string('downpayment_receipt_path')->nullable();
            $table->string('fullpayment_receipt_path')->nullable();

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
