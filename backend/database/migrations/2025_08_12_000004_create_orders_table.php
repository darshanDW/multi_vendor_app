<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vendor_id');
            $table->string('status');
            $table->decimal('total', 10, 2);
            $table->unsignedBigInteger('customization_id')->nullable();
            $table->date('delivery_date');
            $table->text('delivery_address');
            $table->string('payment_method');
            $table->string('tracking_id')->nullable();
            $table->boolean('is_gift')->default(false);
            $table->text('sender_info')->nullable();
            $table->text('receiver_info')->nullable();
            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            // Foreign key for customization_id and coupon_id will be added in a separate migration
        });
    }
    public function down() {
        Schema::dropIfExists('orders');
    }
};
