<?php

namespace App\Console\Commands;

use Database\Seeders\DemoSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DemoSeedCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menjalankan migrate aman lalu mengisi data transaksi & relasi lengkap untuk kebutuhan demo';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('1/2 Menjalankan migrasi database...');
        $this->call('migrate', ['--force' => true]);

        $this->info('2/2 Mengisi data relasi & transaksi demo...');
        $this->call(DemoSeeder::class);

        $this->newLine();
        $this->info('Data demo siap digunakan! Ringkasan isi tabel relasi:');
        $this->table(
            ['Tabel', 'Jumlah Baris'],
            [
                ['alamat_users', DB::table('alamat_users')->count()],
                ['wishlists', DB::table('wishlists')->count()],
                ['keranjangs', DB::table('keranjangs')->count()],
                ['detail_keranjangs', DB::table('detail_keranjangs')->count()],
                ['pesanans', DB::table('pesanans')->count()],
                ['detail_pesanans', DB::table('detail_pesanans')->count()],
                ['pembayarans', DB::table('pembayarans')->count()],
                ['notifikasis', DB::table('notifikasis')->count()],
            ]
        );

        $this->line('Akun Demo (password: password):');
        $this->line(' - Customer : fuady@gmail.com');
        $this->line(' - Admin    : angga@gmail.com');
        $this->line(' - Owner    : joni@gmail.com');

        return self::SUCCESS;
    }
}
