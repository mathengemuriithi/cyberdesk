<?php
// # FILE: database/migrations/2026_01_01_000000_create_cyberdesk_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('store_name')->default('CyberDesk');
            $t->time('opening_time')->default('08:00');
            $t->time('closing_time')->default('21:00');
            $t->string('currency', 3)->default('KES');
            $t->timestamps();
        });
        Schema::create('payment_accounts', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->enum('type', ['cash', 'mpesa', 'bank']);
            $t->decimal('opening_balance', 12, 2)->default(0);
            $t->decimal('current_balance', 12, 2)->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('cyber_services', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->decimal('default_price', 10, 2);
            $t->enum('unit', ['page', 'copy', 'hour', 'job']);
            $t->enum('category', ['print', 'scan', 'type', 'internet', 'other']);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('cyber_sales', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->nullable()->constrained('cyber_services')->nullOnDelete();
            $t->string('service_name');
            $t->unsignedInteger('quantity');
            $t->decimal('unit_price', 10, 2);
            $t->decimal('amount', 10, 2);
            $t->foreignId('payment_account_id')->constrained();
            $t->string('reference')->nullable();
            $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->date('sale_date')->index();
            $t->timestamp('created_at')->nullable();
        });
        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->enum('category', ['rent', 'electricity', 'internet', 'supplies', 'maintenance', 'salary', 'transport', 'other']);
            $t->string('description');
            $t->decimal('amount', 10, 2);
            $t->foreignId('payment_account_id')->constrained();
            $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->date('expense_date')->index();
            $t->timestamp('created_at')->nullable();
        });
        Schema::create('daily_reports', function (Blueprint $t) {
            $t->id();
            $t->date('report_date')->unique();
            $t->decimal('total_sales', 12, 2);
            $t->decimal('total_expenses', 12, 2);
            $t->decimal('net', 12, 2);
            $t->json('per_account');
            $t->string('pdf_path')->nullable();
            $t->timestamp('generated_at')->nullable();
            $t->timestamps();
        });
        Schema::create('reconciliation_entries', function (Blueprint $t) {
            $t->id();
            $t->date('date')->index();
            $t->foreignId('payment_account_id')->constrained();
            $t->decimal('expected_closing', 12, 2);
            $t->decimal('actual_closing', 12, 2);
            $t->decimal('variance', 12, 2);
            $t->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('entered_at');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['reconciliation_entries', 'daily_reports', 'expenses', 'cyber_sales', 'cyber_services', 'payment_accounts', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
