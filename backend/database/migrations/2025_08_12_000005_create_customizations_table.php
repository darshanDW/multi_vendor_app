<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->text('message');
            $table->string('wrap_type');
            $table->string('photo')->nullable();
            $table->date('delivery_date');
            $table->text('vendor_response')->nullable();
            $table->text('alternate_suggestion')->nullable();
            $table->string('status');
            $table->timestamps();
            // Foreign key for order_id will be added in a separate migration
        });
    }
    public function down() {
        Schema::dropIfExists('customizations');
    }
};
