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
        Schema::table('kantin', function (Blueprint $table) {
            // Hapus kolom yang tidak diperlukan
            $table->dropForeign(['produk_id']);
            $table->dropColumn(['produk_id', 'stok', 'harga', 'stok_terjual']);
            $table->date('tanggal')->nullable()->after('nama_kantin'); // Tambahkan kolom tanggal
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kantin', function (Blueprint $table) {
            // Kembalikan kolom jika migrasi di-rollback
            $table->foreignId('produk_id')->nullable()->constrained('products')->onDelete('cascade');
            $table->integer('stok')->nullable();
            $table->decimal('harga', 10, 2)->nullable();
            $table->integer('stok_terjual')->nullable();
            $table->dropColumn('tanggal');
        });
    }
};
