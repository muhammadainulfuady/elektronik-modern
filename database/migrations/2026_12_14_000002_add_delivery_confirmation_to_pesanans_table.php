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
        Schema::table('pesanans', function (Blueprint $table) {
            $table->timestamp('diterima_pada')->nullable()->after('status_pesanan');
            $table->string('catatan_penerimaan', 255)->nullable()->after('diterima_pada');
            $table->string('bukti_penerimaan', 150)->nullable()->after('catatan_penerimaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['diterima_pada', 'catatan_penerimaan', 'bukti_penerimaan']);
        });
    }
};
