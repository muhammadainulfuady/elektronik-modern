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
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('rekening_refund', 150)->nullable()->after('status_konfirmasi');
            $table->string('alasan_batal', 255)->nullable()->after('rekening_refund');
            $table->string('bukti_refund', 150)->nullable()->after('alasan_batal');
            $table->string('catatan_refund', 255)->nullable()->after('bukti_refund');
            $table->timestamp('refund_pada')->nullable()->after('catatan_refund');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn([
                'rekening_refund',
                'alasan_batal',
                'bukti_refund',
                'catatan_refund',
                'refund_pada',
            ]);
        });
    }
};
