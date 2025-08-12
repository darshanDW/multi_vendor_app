<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('business_name');
            $table->text('kyc_docs')->nullable();
            $table->string('status')->default('pending');
            $table->string('contact')->nullable();
            $table->text('delivery_zones')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->text('payment_details')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    public function down() {
        Schema::dropIfExists('vendors');
    }
};
