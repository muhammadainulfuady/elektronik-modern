<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;
    protected $fillable = [
        'id_pesanan',
        'metode_pembayaran',
        'bukti_bayar',
        'status_konfirmasi',
        'rekening_refund',
        'alasan_batal',
        'bukti_refund',
        'catatan_refund',
        'refund_pada',
    ];

    protected $casts = [
        'refund_pada' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
