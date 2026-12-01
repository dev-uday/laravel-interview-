<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 32)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name', 120);
            $table->string('city', 80);
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['card', 'upi', 'cod', 'netbanking']);
            $table->decimal('total_amount', 12, 2);
            $table->timestamps();

            // 1. Composite index for common filter + sort combinations (avoids filesort)
            $table->index(['status', 'created_at', 'id'], 'idx_orders_status_created_id');
            // 2. Index for city + payment filters
            $table->index(['city', 'payment_method', 'created_at'], 'idx_orders_city_payment_date');
            // 3. Index for amount range sorting/filtering
            $table->index(['total_amount', 'id'], 'idx_orders_amount_id');
            // 4. Prefix/B-Tree index for customer search & order lookup
            $table->index('customer_name', 'idx_orders_customer_name');
            $table->index('created_at', 'idx_orders_created_at');
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->constrained('users');
            $table->string('from_status', 20);
            $table->string('to_status', 20);
            $table->timestamp('changed_at')->useCurrent();

            $table->index(['order_id', 'changed_at']);
        });
    }
};
