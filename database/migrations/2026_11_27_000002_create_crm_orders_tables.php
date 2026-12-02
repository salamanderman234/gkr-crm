<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('company_brand', 150)->nullable();
            $table->string('whatsapp_number', 30)->unique();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->string('segment', 100)->nullable(); // Phase 3 CRM Differentiate
            $table->text('preferences')->nullable(); // Phase 3 CRM Customize
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index(['name', 'company_brand']);
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->foreignId('default_division_id')->nullable()->constrained('divisions');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('item_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->foreignId('division_id')->nullable()->constrained('divisions');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_terminal_done')->default(false);
            $table->boolean('is_terminal_cancelled')->default(false);
            $table->boolean('is_active')->default(true);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->date('order_date');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('category_id')->constrained('categories');
            $table->string('title', 200);
            $table->date('target_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('overall_status', 30)->default('dalam_proses'); // dalam_proses, selesai, dibatalkan
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index(['customer_id', 'order_date', 'overall_status', 'target_date'], 'orders_filter_idx');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('item_name', 200);
            $table->foreignId('category_id')->nullable()->constrained('categories');
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 50);
            $table->foreignId('division_id')->constrained('divisions');
            $table->foreignId('status_id')->constrained('item_statuses');
            $table->date('target_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'division_id', 'status_id']);
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained('order_items')->cascadeOnDelete();
            $table->string('file_name', 255);
            $table->string('storage_path', 500);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size_bytes');
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('item_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->foreignId('changed_by_user_id')->constrained('users');
            $table->foreignId('division_id')->nullable()->constrained('divisions');
            $table->foreignId('from_status_id')->nullable()->constrained('item_statuses');
            $table->foreignId('to_status_id')->constrained('item_statuses');
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['order_id', 'order_item_id', 'created_at']);
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('sequence_counters', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->unsignedInteger('last_value')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sequence_counters');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('item_status_logs');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('item_statuses');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('customers');
    }
};
