<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('stock');
            $table->boolean('is_customizable')->default(false);
            $table->text('wrap_options')->nullable();
            $table->text('delivery_dates')->nullable();
            $table->text('images')->nullable();
            $table->string('category');
            $table->text('tags')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }
    public function down() {
        Schema::dropIfExists('products');
    }
};
