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
        Schema::table('pesanan', function (Blueprint $table) {
            $table->unsignedBigInteger('kantin_id')->nullable()->after('status');
            $table->unsignedBigInteger('event_id')->nullable()->after('kantin_id');
            $table->unsignedBigInteger('pre_order_id')->nullable()->after('event_id');

            $table->foreign('kantin_id')->references('id')->on('kantin')->onDelete('set null');
            $table->foreign('event_id')->references('id')->on('event')->onDelete('set null');
            $table->foreign('pre_order_id')->references('id')->on('pre_order')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropForeign(['kantin_id']);
            $table->dropForeign(['event_id']);
            $table->dropForeign(['pre_order_id']);

            $table->dropColumn(['kantin_id', 'event_id', 'pre_order_id']);
        });
    }
};
