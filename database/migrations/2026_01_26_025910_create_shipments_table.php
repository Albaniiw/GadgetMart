<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('tracking_number')->unique();
            $table->string('barcode')->unique();
            $table->foreignId('courier_id')->nullable()->constrained('users');
            $table->enum('status', [
                'waiting_pickup',
                'in_transit',
                'arrived_dc',
                'out_for_delivery',
                'delivered',
                'returned'
            ])->default('waiting_pickup');
            $table->timestamp('picked_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
