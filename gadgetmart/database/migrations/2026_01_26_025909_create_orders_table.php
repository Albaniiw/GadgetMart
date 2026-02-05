<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('store_id')->constrained();
            $table->foreignId('customer_address_id')->constrained();
            $table->bigInteger('subtotal');
            $table->bigInteger('shipping_cost');
            $table->bigInteger('protection_fee')->default(0);
            $table->bigInteger('commission')->default(0);
            $table->bigInteger('total');
            $table->enum('status', [
                'pending_payment',
                'paid',
                'packed',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending_payment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
