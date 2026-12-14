<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Ekspedisi;
use App\Models\Produk;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    /**
     * Fallback 1x1 PNG bytes used if demo receipt image is missing on disk.
     */
    private const FALLBACK_PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    /**
     * Populate realistic relational/transactional demo data without resetting master tables.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->orderBy('id_users')->get();
        $produks = Produk::orderBy('id_produk')->get();
        $ekspedisis = Ekspedisi::orderBy('id_ekspedisi')->get();
        $promos = Promo::where('kode_voucher', '!=', 'NO-VOUCHER')
            ->orderBy('id_promo')
            ->get();

        if ($customers->isEmpty() || $produks->isEmpty() || $ekspedisis->isEmpty() || !Desa::exists()) {
            $this->command?->warn('Master data belum lengkap. Jalankan DatabaseSeeder master terlebih dahulu.');
            return;
        }

        $this->ensureReceiptImages();
        $this->resetTransactionalTables();

        $customerMain = $customers->first();
        $customerAlt = $customers->count() > 1 ? $customers->get(1) : $customerMain;

        // 1. Alamat Customer menggunakan ID desa asli dari database
        $desaList = $this->pickSampleDesas(4);
        $alamatIds = $this->seedAddresses($customerMain->id_users, $customerAlt->id_users, $desaList);

        // 2. Wishlist & Keranjang
        $this->seedWishlists($customerMain->id_users, $customerAlt->id_users, $produks);
        $this->seedCarts($customerMain->id_users, $customerAlt->id_users, $produks);

        // 3. Transaksi Pesanan + Detail + Pembayaran (bulan ini, 7 hari terakhir, dan bulan lalu)
        $orderTemplates = $this->buildOrderTemplates($customerMain->id_users, $customerAlt->id_users, $alamatIds);
        $this->seedOrders($orderTemplates, $produks, $ekspedisis, $promos);

        // 4. Notifikasi Customer
        $this->seedNotifications($customerMain->id_users, $customerAlt->id_users);
    }

    private function ensureReceiptImages(): void
    {
        foreach (['payments/demo-bukti-transfer.png', 'payments/demo-bukti-ewallet.png'] as $path) {
            if (!Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, base64_decode(self::FALLBACK_PNG_BASE64));
            }
        }
    }

    private function resetTransactionalTables(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ([
            'pembayarans',
            'detail_pesanans',
            'pesanans',
            'detail_keranjangs',
            'keranjangs',
            'wishlists',
            'notifikasis',
            'alamat_users',
        ] as $table) {
            DB::table($table)->truncate();
        }

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Pick existing village IDs (prioritizing East Java areas when available).
     *
     * @return array<int, int>
     */
    private function pickSampleDesas(int $count): array
    {
        $preferred = Desa::whereHas('kecamatan.kota', function ($query) {
            $query->where('nama_kota', 'like', '%Gresik%')
                ->orWhere('nama_kota', 'like', '%Bangkalan%')
                ->orWhere('nama_kota', 'like', '%Surabaya%');
        })
            ->limit($count)
            ->pluck('id_desa')
            ->all();

        if (count($preferred) >= $count) {
            return $preferred;
        }

        return Desa::query()->limit($count)->pluck('id_desa')->all();
    }

    /**
     * @param array<int, int> $desaList
     * @return array<int, int>
     */
    private function seedAddresses(int $mainUserId, int $altUserId, array $desaList): array
    {
        $records = [
            [
                'id_users' => $mainUserId,
                'id_desa' => $desaList[0],
                'label_alamat' => 'Rumah Utama',
                'nomor_telepon' => '085808406486',
                'detail_alamat' => 'Jl. Veteran No. 18, Kebomas, Gresik',
                'is_utama' => 1,
            ],
            [
                'id_users' => $mainUserId,
                'id_desa' => $desaList[1 % count($desaList)],
                'label_alamat' => 'Kos Kampus UTM',
                'nomor_telepon' => '085808406486',
                'detail_alamat' => 'Jl. Raya Telang Gang 3 No. 12, Kamal, Bangkalan',
                'is_utama' => 0,
            ],
            [
                'id_users' => $altUserId,
                'id_desa' => $desaList[2 % count($desaList)],
                'label_alamat' => 'Rumah',
                'nomor_telepon' => '081234567801',
                'detail_alamat' => 'Jl. Ahmad Yani No. 45, Surabaya',
                'is_utama' => 1,
            ],
            [
                'id_users' => $altUserId,
                'id_desa' => $desaList[3 % count($desaList)],
                'label_alamat' => 'Kantor',
                'nomor_telepon' => '081234567802',
                'detail_alamat' => 'Perkantoran Graha Teknologi Lt. 2, Surabaya',
                'is_utama' => 0,
            ],
        ];

        $ids = [];
        foreach ($records as $row) {
            $ids[] = DB::table('alamat_users')->insertGetId($row);
        }

        return $ids;
    }

    private function seedWishlists(int $mainUserId, int $altUserId, $produks): void
    {
        $total = $produks->count();
        $rows = [];

        foreach ([0, 2, 5, 8] as $idx) {
            $rows[] = [
                'id_users' => $mainUserId,
                'id_produk' => $produks[$idx % $total]->id_produk,
            ];
        }

        foreach ([1, 4, 7] as $idx) {
            $rows[] = [
                'id_users' => $altUserId,
                'id_produk' => $produks[$idx % $total]->id_produk,
            ];
        }

        DB::table('wishlists')->insert($rows);
    }

    private function seedCarts(int $mainUserId, int $altUserId, $produks): void
    {
        $total = $produks->count();

        $mainCartId = DB::table('keranjangs')->insertGetId(['id_users' => $mainUserId]);
        $altCartId = DB::table('keranjangs')->insertGetId(['id_users' => $altUserId]);

        DB::table('detail_keranjangs')->insert([
            [
                'id_keranjang' => $mainCartId,
                'id_produk' => $produks[1 % $total]->id_produk,
                'qty' => 1,
            ],
            [
                'id_keranjang' => $mainCartId,
                'id_produk' => $produks[6 % $total]->id_produk,
                'qty' => 2,
            ],
            [
                'id_keranjang' => $mainCartId,
                'id_produk' => $produks[10 % $total]->id_produk,
                'qty' => 1,
            ],
            [
                'id_keranjang' => $altCartId,
                'id_produk' => $produks[3 % $total]->id_produk,
                'qty' => 1,
            ],
            [
                'id_keranjang' => $altCartId,
                'id_produk' => $produks[9 % $total]->id_produk,
                'qty' => 2,
            ],
        ]);
    }

    /**
     * Build 15 diverse order scenarios covering all statuses, months, and best-seller thresholds.
     *
     * @param array<int, int> $alamatIds
     * @return array<int, array<string, mixed>>
     */
    private function buildOrderTemplates(int $mainUserId, int $altUserId, array $alamatIds): array
    {
        $now = Carbon::now();
        $mainAlamat = $alamatIds[0];
        $mainAlamat2 = $alamatIds[1] ?? $mainAlamat;
        $altAlamat = $alamatIds[2] ?? $mainAlamat;
        $altAlamat2 = $alamatIds[3] ?? $altAlamat;

        return [
            // --- Bulan lalu (4 pesanan selesai untuk metrik pertumbuhan Owner Dashboard) ---
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat,
                'date' => $now->copy()->subMonthNoOverflow()->startOfMonth()->addDays(4)->setTime(10, 15),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 0,
                'promo_idx' => 0,
                'items' => [[0, 4], [6, 5]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat,
                'date' => $now->copy()->subMonthNoOverflow()->startOfMonth()->addDays(9)->setTime(14, 20),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 1,
                'promo_idx' => 1,
                'items' => [[13, 3], [10, 4]],
            ],
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat2,
                'date' => $now->copy()->subMonthNoOverflow()->startOfMonth()->addDays(15)->setTime(16, 40),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 2,
                'promo_idx' => null,
                'items' => [[19, 3], [12, 4]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat2,
                'date' => $now->copy()->subMonthNoOverflow()->startOfMonth()->addDays(22)->setTime(11, 5),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 3,
                'promo_idx' => 2,
                'items' => [[4, 5], [7, 6]],
            ],

            // --- Bulan ini (6 pesanan selesai lintas kategori & 7 hari terakhir) ---
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat,
                'date' => $now->copy()->subDays(10)->setTime(9, 30),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 0,
                'promo_idx' => 0,
                'items' => [[0, 6], [6, 6], [14, 4]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat,
                'date' => $now->copy()->subDays(6)->setTime(13, 15),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 1,
                'promo_idx' => 1,
                'items' => [[13, 5], [15, 5], [7, 5]],
            ],
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat,
                'date' => $now->copy()->subDays(5)->setTime(15, 45),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 2,
                'promo_idx' => null,
                'items' => [[19, 5], [10, 4]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat2,
                'date' => $now->copy()->subDays(4)->setTime(11, 10),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 4,
                'promo_idx' => 3,
                'items' => [[4, 6], [11, 3]],
            ],
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat2,
                'date' => $now->copy()->subDays(3)->setTime(16, 0),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 0,
                'promo_idx' => 0,
                'items' => [[16, 4], [14, 4]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat,
                'date' => $now->copy()->subDays(2)->setTime(10, 50),
                'status' => 'selesai',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 3,
                'promo_idx' => null,
                'items' => [[15, 6], [19, 3], [6, 2]],
            ],

            // --- Status dikirim (siap diklik "Selesai" oleh Customer saat demo) ---
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat,
                'date' => $now->copy()->subDays(2)->setTime(19, 15),
                'status' => 'dikirim',
                'confirm' => 1,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 0,
                'promo_idx' => 1,
                'items' => [[1, 1], [8, 2]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat,
                'date' => $now->copy()->subDays(1)->setTime(14, 10),
                'status' => 'dikirim',
                'confirm' => 1,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 1,
                'promo_idx' => null,
                'items' => [[13, 3], [10, 3]],
            ],

            // --- Status diproses (siap dikirim oleh Admin saat demo) ---
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat2,
                'date' => $now->copy()->subDays(1)->setTime(9, 25),
                'status' => 'diproses',
                'confirm' => 1,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 2,
                'promo_idx' => 0,
                'items' => [[17, 1], [7, 2]],
            ],

            // --- Status menunggu (siap diverifikasi pembayarannya oleh Admin saat demo) ---
            [
                'user_id' => $mainUserId,
                'alamat_id' => $mainAlamat,
                'date' => $now->copy()->subHours(5),
                'status' => 'menunggu',
                'confirm' => 0,
                'method' => 'Transfer Bank',
                'ekspedisi_idx' => 0,
                'promo_idx' => 1,
                'items' => [[2, 1], [9, 2]],
            ],
            [
                'user_id' => $altUserId,
                'alamat_id' => $altAlamat2,
                'date' => $now->copy()->subHours(2),
                'status' => 'menunggu',
                'confirm' => 0,
                'method' => 'E-Wallet',
                'ekspedisi_idx' => 4,
                'promo_idx' => null,
                'items' => [[5, 2], [20, 1]],
            ],
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $templates
     */
    private function seedOrders(array $templates, $produks, $ekspedisis, $promos): void
    {
        $produkCount = $produks->count();
        $ekspedisiCount = $ekspedisis->count();
        $promoCount = $promos->count();

        foreach ($templates as $tpl) {
            $ekspedisi = $ekspedisis[$tpl['ekspedisi_idx'] % $ekspedisiCount];
            $promo = ($tpl['promo_idx'] !== null && $promoCount > 0)
                ? $promos[$tpl['promo_idx'] % $promoCount]
                : null;

            $subtotal = 0;
            $lineItems = [];
            foreach ($tpl['items'] as [$produkIndex, $qty]) {
                $produk = $produks[$produkIndex % $produkCount];
                $subtotal += ((int) $produk->harga) * $qty;
                $lineItems[] = [
                    'id_produk' => $produk->id_produk,
                    'qty' => $qty,
                    'harga_beli' => (int) $produk->harga,
                ];
            }

            $diskon = 0;
            if ($promo) {
                $diskon = $promo->tipe_diskon === 'persen'
                    ? min($subtotal, (int) floor($subtotal * $promo->nilai_diskon / 100))
                    : min($subtotal, (int) $promo->nilai_diskon);
            }

            $ongkir = (int) $ekspedisi->biaya_pengiriman;
            $totalBayar = max(0, $subtotal - $diskon) + $ongkir;

            $pesananId = DB::table('pesanans')->insertGetId([
                'id_users' => $tpl['user_id'],
                'id_alamat' => $tpl['alamat_id'],
                'id_promo' => $promo?->id_promo,
                'id_ekspedisi' => $ekspedisi->id_ekspedisi,
                'tanggal_pesan' => $tpl['date'],
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'no_resi' => '',
                'ongkos_kirim' => $ongkir,
                'total_bayar' => $totalBayar,
                'status_pesanan' => $tpl['status'],
            ]);

            DB::table('pesanans')
                ->where('id_pesanan', $pesananId)
                ->update(['no_resi' => 'RESI-' . $pesananId]);

            foreach ($lineItems as $item) {
                DB::table('detail_pesanans')->insert([
                    'id_pesanan' => $pesananId,
                    'id_produk' => $item['id_produk'],
                    'qty' => $item['qty'],
                    'harga_beli' => $item['harga_beli'],
                ]);
            }

            DB::table('pembayarans')->insert([
                'id_pesanan' => $pesananId,
                'metode_pembayaran' => $tpl['method'],
                'bukti_bayar' => $tpl['method'] === 'E-Wallet'
                    ? 'demo-bukti-ewallet.png'
                    : 'demo-bukti-transfer.png',
                'status_konfirmasi' => $tpl['confirm'],
            ]);
        }
    }

    private function seedNotifications(int $mainUserId, int $altUserId): void
    {
        DB::table('notifikasis')->insert([
            [
                'id_users' => $mainUserId,
                'judul' => 'Pesanan Dikirim',
                'pesan' => 'Pesanan RESI-11 sedang dalam proses pengiriman menuju alamat Gresik.',
                'is_read' => 0,
            ],
            [
                'id_users' => $mainUserId,
                'judul' => 'Pembayaran Terverifikasi',
                'pesan' => 'Pembayaran untuk pesanan RESI-13 sudah diverifikasi admin dan sedang dikemas.',
                'is_read' => 0,
            ],
            [
                'id_users' => $mainUserId,
                'judul' => 'Pesanan Berhasil Dibuat',
                'pesan' => 'Pesanan RESI-14 sudah diterima dan menunggu verifikasi pembayaran admin.',
                'is_read' => 0,
            ],
            [
                'id_users' => $mainUserId,
                'judul' => 'Promo Aktif: PROMO01',
                'pesan' => 'Gunakan voucher PROMO01 untuk mendapatkan potongan harga spesial belanja elektronik.',
                'is_read' => 0,
            ],
            [
                'id_users' => $mainUserId,
                'judul' => 'Pesanan Selesai',
                'pesan' => 'Terima kasih! Pesanan RESI-9 telah selesai.',
                'is_read' => 1,
            ],
            [
                'id_users' => $altUserId,
                'judul' => 'Pesanan Dikirim',
                'pesan' => 'Pesanan RESI-12 sedang dalam perjalanan menuju Surabaya.',
                'is_read' => 0,
            ],
            [
                'id_users' => $altUserId,
                'judul' => 'Pesanan Berhasil Dibuat',
                'pesan' => 'Pesanan RESI-15 menunggu verifikasi pembayaran oleh admin.',
                'is_read' => 0,
            ],
        ]);
    }
}
