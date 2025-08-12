<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('customization_id')->references('id')->on('customizations')->onDelete('set null');
            $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('set null');
        });
        Schema::table('customizations', function (Blueprint $table) {
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }
    public function down() {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customization_id']);
        });
        Schema::table('customizations', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });
    }
};
