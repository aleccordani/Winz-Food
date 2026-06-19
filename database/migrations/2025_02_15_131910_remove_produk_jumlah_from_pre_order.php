<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pre_order', function (Blueprint $table) {
            // Hapus foreign key dulu
            $table->dropForeign(['produk_id']);
            // Hapus kolom
            $table->dropColumn(['produk_id', 'jumlah', 'customer_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pre_order', function (Blueprint $table) {
            $table->unsignedBigInteger('produk_id')->nullable();
            $table->integer('jumlah')->nullable();
            $table->string('customer_name')->nullable();

            // Kalau mau balik, buat foreign key lagi (opsional)
            $table->foreign('produk_id')->references('id')->on('products')->onDelete('cascade');
        });
    }
};
