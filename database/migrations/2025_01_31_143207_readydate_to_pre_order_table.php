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
            $table->string('customer_name')->after('produk_id'); // Nama customer
            $table->date('ready_date')->nullable()->after('jumlah'); // Tanggal ready
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pre_order', function (Blueprint $table) {
            $table->dropColumn('customer_name');
            $table->dropColumn('ready_date');
        });
    }
};
