<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('category', 60);
            $table->string('unit', 20);
            $table->unsignedInteger('rate');
            $table->string('estimate', 40);
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('laundry_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->default('FreshClean Laundry');
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('address')->nullable();
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();
            $table->timestamps();
        });

        Schema::create('laundry_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('note_number', 32)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 30)->nullable();
            $table->unsignedBigInteger('total');
            $table->string('payment_status', 24)->default('unpaid')->index();
            $table->string('payment_method', 32)->nullable();
            $table->string('payment_reference')->nullable();
            $table->text('payment_url')->nullable();
            $table->string('status', 32)->default('Diterima')->index();
            $table->string('estimate')->nullable();
            $table->timestamps();
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('laundry_transactions')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('laundry_services')->nullOnDelete();
            $table->string('service_name', 100);
            $table->string('unit', 20);
            $table->decimal('quantity', 10, 2);
            $table->unsignedInteger('rate');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('courier_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('laundry_transactions')->cascadeOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('courier_name', 100)->nullable();
            $table->string('kind', 24);
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->string('address');
            $table->string('status', 32)->default('Menunggu');
            $table->timestamps();
            $table->index(['courier_id', 'scheduled_date', 'status']);
        });

        Schema::create('transaction_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('laundry_transactions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32);
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['transaction_id', 'created_at']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('transaction_status_histories');
        Schema::dropIfExists('courier_schedules');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('laundry_transactions');
        Schema::dropIfExists('laundry_profiles');
        Schema::dropIfExists('laundry_services');
    }
};
