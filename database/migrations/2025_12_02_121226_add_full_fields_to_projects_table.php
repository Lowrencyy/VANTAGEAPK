<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // FINANCE FIELDS
            if (! Schema::hasColumn('projects', 'total_price')) {
                $table->decimal('total_price', 12, 2)->default(0)->after('status');
            }

            if (! Schema::hasColumn('projects', 'total_expenses')) {
                $table->decimal('total_expenses', 12, 2)->default(0)->after('total_price');
            }

            if (! Schema::hasColumn('projects', 'client_paid')) {
                $table->decimal('client_paid', 12, 2)->default(0)->after('total_expenses');
            }

            // RELATIONS
            if (! Schema::hasColumn('projects', 'project_manager_id')) {
                $table->unsignedBigInteger('project_manager_id')->nullable()->after('client_paid');
            }

            if (! Schema::hasColumn('projects', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('project_manager_id');
            }

            if (! Schema::hasColumn('projects', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }

            // PROGRESS
            if (! Schema::hasColumn('projects', 'progress')) {
                $table->integer('progress')->default(0)->after('updated_by');
            }

            // RECEIPTS
            if (! Schema::hasColumn('projects', 'downpayment_receipt_path')) {
                $table->string('downpayment_receipt_path')->nullable()->after('progress');
            }

            if (! Schema::hasColumn('projects', 'fullpayment_receipt_path')) {
                $table->string('fullpayment_receipt_path')->nullable()->after('downpayment_receipt_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Down safe din – drop kung existing
            $cols = [
                'total_price',
                'total_expenses',
                'client_paid',
                'project_manager_id',
                'created_by',
                'updated_by',
                'progress',
                'downpayment_receipt_path',
                'fullpayment_receipt_path',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
