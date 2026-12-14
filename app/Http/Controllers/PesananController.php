<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Produk;
use App\Models\Ekspedisi;
use App\Models\AlamatUser;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Promo;
use App\Models\Keranjang;
use App\Models\User;
use App\Traits\OrderStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    use OrderStats;

    /**
     * Status flow yang berurutan.
     */
    private const STATUS_FLOW = ['menunggu', 'diproses', 'dikirim', 'selesai'];

    /**
     * Admin: daftar pesanan.
     */
    public function index()
    {
        $pesanans = Pesanan::with([
                'user:id_users,nama,email',
                'pembayaran:id_pembayaran,id_pesanan,metode_pembayaran,status_konfirmasi,bukti_bayar,rekening_refund,alasan_batal,bukti_refund,catatan_refund,refund_pada',
                'ekspedisi:id_ekspedisi,nama_ekspedisi,biaya_pengiriman',
                'detailPesanans.produk:id_produk,nama_produk,gambar,harga',
                'promo',
            ])
            ->select('id_pesanan','id_users','id_ekspedisi','id_promo','id_alamat','no_resi','tanggal_pesan',
                     'status_pesanan','diterima_pada','catatan_penerimaan','bukti_penerimaan','total_bayar','subtotal','diskon','ongkos_kirim')
            ->latest('tanggal_pesan')
            ->paginate(20);

        $statusCounts = $this->getOrderStats();
        $stats = $this->mapStatusCounts($statusCounts);

        $jumlahMenunggu    = $stats['menunggu'];
        $jumlahDiproses    = $stats['diproses'];
        $jumlahDikirim     = $stats['dikirim'];
        $jumlahSelesai     = $stats['selesai'];
        $jumlahDibatalkan  = $stats['dibatalkan'];
        $jumlahPerluRefund = Pembayaran::where('status_konfirmasi', 3)->count();

        return view('admin.orders', compact(
            'pesanans',
            'jumlahDiproses',
            'jumlahDikirim',
            'jumlahSelesai',
            'jumlahMenunggu',
            'jumlahDibatalkan',
            'jumlahPerluRefund'
        ));
    }

    /**
     * Update status pesanan secara berurutan (admin).
     * menunggu → diproses → dikirim → selesai
     */
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_pesanan' => ['required', 'in:menunggu,diproses,dikirim,selesai'],
        ]);

        $currentIndex = array_search($pesanan->status_pesanan, self::STATUS_FLOW, true);
        $newIndex = array_search($data['status_pesanan'], self::STATUS_FLOW, true);

        // Validasi: Status hanya boleh maju satu langkah ke depan
        if ($currentIndex === false || $newIndex === false || $newIndex !== $currentIndex + 1) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Status hanya bisa diubah ke tahap berikutnya secara berurutan.');
        }

        // Admin tidak boleh mengubah status ke 'selesai', itu hak customer
        if ($data['status_pesanan'] === 'selesai') {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Hanya pelanggan yang dapat menandai pesanan sebagai selesai.');
        }

        // Validasi Ekstra: Wajib verifikasi pembayaran jika mau ke "diproses"
        if ($data['status_pesanan'] === 'diproses' && (int) ($pesanan->pembayaran?->status_konfirmasi ?? 0) !== 1) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Pembayaran harus diverifikasi oleh admin sebelum pesanan dapat diproses.');
        }

        DB::transaction(function () use ($pesanan, $data) {
            $pesanan->update($data);
            $this->notifyCustomer(
                $pesanan->id_users,
                $this->statusNotificationTitle($pesanan->status_pesanan),
                $this->statusNotificationMessage($pesanan)
            );
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('status', 'Status pesanan ' . $pesanan->no_resi . ' berhasil diperbarui.');
    }

    /**
     * Customer: tandai pesanan sebagai selesai & simpan konfirmasi penerimaan.
     */
    public function completeOrder(Request $request, Pesanan $pesanan)
    {
        // Pastikan pesanan milik user yang sedang login
        if ($pesanan->id_users !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        // Hanya bisa diselesaikan jika statusnya 'dikirim'
        if ($pesanan->status_pesanan !== 'dikirim') {
            return back()->with('error', 'Pesanan hanya dapat diselesaikan jika sudah dalam pengiriman.');
        }

        $validated = $request->validate([
            'catatan_penerimaan' => ['nullable', 'string', 'max:255'],
            'bukti_penerimaan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'catatan_penerimaan.max' => 'Catatan penerimaan maksimal 255 karakter.',
            'bukti_penerimaan.image' => 'Bukti penerimaan harus berupa gambar.',
            'bukti_penerimaan.mimes' => 'Format foto bukti terima harus JPG, PNG, atau WEBP.',
            'bukti_penerimaan.max' => 'Ukuran foto bukti terima maksimal 5MB.',
        ]);

        $receiptFilename = null;
        if ($request->hasFile('bukti_penerimaan')) {
            $file = $request->file('bukti_penerimaan');
            $receiptFilename = 'recv-' . $pesanan->id_pesanan . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('receipts', $receiptFilename, 'public');
        }

        $receivedAt = now();
        $note = trim((string) ($validated['catatan_penerimaan'] ?? ''));

        DB::transaction(function () use ($pesanan, $receivedAt, $note, $receiptFilename) {
            $pesanan->update([
                'status_pesanan' => 'selesai',
                'diterima_pada' => $receivedAt,
                'catatan_penerimaan' => $note !== '' ? $note : 'Paket telah diterima dengan baik oleh pembeli.',
                'bukti_penerimaan' => $receiptFilename,
            ]);

            $this->notifyCustomer(
                $pesanan->id_users,
                'Pesanan Selesai',
                'Terima kasih! Pesanan ' . $pesanan->no_resi . ' telah dikonfirmasi tiba pada ' . $receivedAt->format('d M Y H:i') . '.'
            );

            $customerName = Auth::user()->nama ?? 'Customer';
            $this->notifyAdmins(
                'Paket Diterima: ' . $pesanan->no_resi,
                'Customer ' . $customerName . ' mengonfirmasi pesanan ' . $pesanan->no_resi . ' telah diterima pada ' . $receivedAt->format('d M Y, H:i') . '.'
            );
        });

        return redirect()
            ->route('customer.orders')
            ->with('status', 'Pesanan ' . $pesanan->no_resi . ' telah diselesaikan & dikonfirmasi ke Admin. Terima kasih telah berbelanja!');
    }

    /**
     * Customer: batalkan pesanan yang masih menunggu konfirmasi pembayaran.
     */
    public function cancelOrder(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->id_users !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($pesanan->status_pesanan !== 'menunggu') {
            return back()->with('error', 'Pesanan yang sudah diproses atau dikirim tidak dapat dibatalkan.');
        }

        if ((int) ($pesanan->pembayaran?->status_konfirmasi ?? 0) === 1) {
            return back()->with('error', 'Pembayaran sudah diverifikasi admin, pesanan tidak dapat dibatalkan.');
        }

        $hasPendingProof = $pesanan->pembayaran
            && !empty($pesanan->pembayaran->bukti_bayar)
            && (int) $pesanan->pembayaran->status_konfirmasi === 0;

        $validated = $request->validate([
            'rekening_refund' => [$hasPendingProof ? 'required' : 'nullable', 'string', 'max:150'],
            'alasan_batal' => ['nullable', 'string', 'max:255'],
        ], [
            'rekening_refund.required' => 'Mohon cantumkan rekening bank / nomor E-Wallet tujuan pengembalian dana (refund).',
            'rekening_refund.max' => 'Info rekening refund maksimal 150 karakter.',
            'alasan_batal.max' => 'Alasan pembatalan maksimal 255 karakter.',
        ]);

        $rekeningRefund = trim((string) ($validated['rekening_refund'] ?? ''));
        $alasanBatal = trim((string) ($validated['alasan_batal'] ?? ''));
        $needsRefund = false;

        DB::transaction(function () use ($pesanan, $rekeningRefund, $alasanBatal, &$needsRefund) {
            $lockedOrder = Pesanan::with(['detailPesanans', 'promo', 'pembayaran', 'user'])
                ->where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status_pesanan !== 'menunggu') {
                return;
            }

            foreach ($lockedOrder->detailPesanans as $detail) {
                Produk::where('id_produk', $detail->id_produk)->increment('stok', $detail->qty);
            }

            if ($lockedOrder->promo && $lockedOrder->promo->kode_voucher !== 'NO-VOUCHER') {
                Promo::where('id_promo', $lockedOrder->promo->id_promo)->increment('kuota');
            }

            $lockedOrder->update(['status_pesanan' => 'dibatalkan']);

            $pembayaran = $lockedOrder->pembayaran;
            if ($pembayaran && !empty($pembayaran->bukti_bayar) && (int) $pembayaran->status_konfirmasi === 0) {
                $pembayaran->update([
                    'status_konfirmasi' => 3, // Menunggu Refund Admin
                    'rekening_refund' => $rekeningRefund !== '' ? $rekeningRefund : null,
                    'alasan_batal' => $alasanBatal !== '' ? $alasanBatal : null,
                ]);
                $needsRefund = true;

                $this->notifyCustomer(
                    $lockedOrder->id_users,
                    'Pesanan Dibatalkan (Menunggu Refund)',
                    'Pesanan ' . $lockedOrder->no_resi . ' dibatalkan. Permintaan refund ke (' . $rekeningRefund . ') sudah diteruskan ke Admin untuk pengiriman bukti transfer balik.'
                );

                $this->notifyAdmins(
                    'Permintaan Refund: ' . $lockedOrder->no_resi,
                    'Customer ' . ($lockedOrder->user->nama ?? '-') . ' membatalkan ' . $lockedOrder->no_resi . ' (Rp ' . number_format($lockedOrder->total_bayar, 0, ',', '.') . '). Tujuan refund: ' . $rekeningRefund . ($alasanBatal !== '' ? ' · Alasan: ' . $alasanBatal : '')
                );
            } else {
                if ($pembayaran && $alasanBatal !== '') {
                    $pembayaran->update(['alasan_batal' => $alasanBatal]);
                }

                $this->notifyCustomer(
                    $lockedOrder->id_users,
                    'Pesanan Dibatalkan',
                    'Pesanan ' . $lockedOrder->no_resi . ' berhasil dibatalkan dan stok produk telah dikembalikan.'
                );

                $this->notifyAdmins(
                    'Pesanan Dibatalkan: ' . $lockedOrder->no_resi,
                    'Customer ' . ($lockedOrder->user->nama ?? '-') . ' membatalkan pesanan ' . $lockedOrder->no_resi . ($alasanBatal !== '' ? ' (' . $alasanBatal . ')' : '.')
                );
            }
        });

        $msg = $needsRefund
            ? 'Pesanan ' . $pesanan->no_resi . ' dibatalkan. Tujuan refund sudah dikirim ke Admin untuk proses transfer balik.'
            : 'Pesanan ' . $pesanan->no_resi . ' berhasil dibatalkan.';

        return redirect()
            ->route('customer.orders')
            ->with('status', $msg);
    }

    /**
     * Customer: konfirmasi bahwa dana refund dari admin sudah diterima.
     */
    public function confirmRefundReceived(Pesanan $pesanan)
    {
        if ($pesanan->id_users !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($pesanan->status_pesanan !== 'dibatalkan' || !$pesanan->pembayaran || (int) $pesanan->pembayaran->status_konfirmasi !== 4) {
            return back()->with('error', 'Konfirmasi refund hanya tersedia setelah Admin mengunggah bukti transfer refund.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->pembayaran->update(['status_konfirmasi' => 5]);

            $this->notifyCustomer(
                $pesanan->id_users,
                'Refund Selesai Dikonfirmasi',
                'Terima kasih, konfirmasi penerimaan refund untuk pesanan ' . $pesanan->no_resi . ' telah tercatat.'
            );

            $customerName = Auth::user()->nama ?? 'Customer';
            $this->notifyAdmins(
                'Refund Diterima Customer: ' . $pesanan->no_resi,
                'Customer ' . $customerName . ' mengonfirmasi dana refund untuk pesanan ' . $pesanan->no_resi . ' sudah diterima.'
            );
        });

        return redirect()
            ->route('customer.orders')
            ->with('status', 'Terima kasih! Pengembalian dana untuk pesanan ' . $pesanan->no_resi . ' telah dikonfirmasi selesai.');
    }

    /**
     * Customer: upload ulang bukti pembayaran jika ditolak admin.
     */
    public function reuploadPayment(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->id_users !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($pesanan->status_pesanan !== 'menunggu' || !$pesanan->pembayaran || (int) $pesanan->pembayaran->status_konfirmasi !== 2) {
            return back()->with('error', 'Upload ulang bukti pembayaran hanya tersedia untuk pesanan dengan pembayaran yang ditolak.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'bukti_bayar.required' => 'Silakan pilih file bukti pembayaran baru.',
            'bukti_bayar.mimes' => 'Format bukti bayar harus berupa JPG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran file bukti bayar maksimal 5MB.',
        ]);

        $file = $request->file('bukti_bayar');
        $newFilename = 'pay-' . $pesanan->id_pesanan . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('payments', $newFilename, 'public');

        $oldFile = $pesanan->pembayaran->bukti_bayar;
        if ($oldFile && !str_starts_with($oldFile, 'demo-bukti-')) {
            Storage::disk('public')->delete('payments/' . $oldFile);
        }

        DB::transaction(function () use ($pesanan, $newFilename) {
            $pesanan->pembayaran->update([
                'bukti_bayar' => $newFilename,
                'status_konfirmasi' => 0,
            ]);

            $this->notifyCustomer(
                $pesanan->id_users,
                'Bukti Bayar Diunggah Ulang',
                'Bukti pembayaran baru untuk pesanan ' . $pesanan->no_resi . ' sedang menunggu verifikasi admin.'
            );
        });

        return redirect()
            ->route('customer.orders')
            ->with('status', 'Bukti pembayaran berhasil diunggah ulang dan menunggu verifikasi admin.');
    }

    /**
     * Customer: riwayat pesanan.
     */
    public function customerOrders()
    {
        $pesanans = Pesanan::with([
                'detailPesanans.produk:id_produk,nama_produk,gambar,harga',
                'ekspedisi:id_ekspedisi,nama_ekspedisi,biaya_pengiriman',
                'pembayaran:id_pembayaran,id_pesanan,metode_pembayaran,status_konfirmasi,bukti_bayar,rekening_refund,alasan_batal,bukti_refund,catatan_refund,refund_pada',
                'promo',
            ])
            ->select('id_pesanan','id_users','id_ekspedisi','id_promo','id_alamat','no_resi','tanggal_pesan',
                     'status_pesanan','diterima_pada','catatan_penerimaan','bukti_penerimaan','total_bayar','subtotal','diskon','ongkos_kirim')
            ->where('id_users', Auth::id())
            ->latest('tanggal_pesan')
            ->paginate(10);

        return view('customer.orders', compact('pesanans'));
    }

    /**
     * Customer: proses beli sekarang bypass keranjang.
     */
    public function buyNow(Request $request)
    {
        $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produks,id_produk'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $produk = Produk::findOrFail($request->id_produk);
        if ($produk->stok < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        session(['buy_now_item' => [
            'id_produk' => $produk->id_produk,
            'qty' => $request->qty,
        ]]);

        return redirect()->route('customer.checkout');
    }

    /**
     * Customer: checkout dari keranjang.
     */
    public function checkout()
    {
        $buyNowItem = session('buy_now_item');
        $items    = [];
        $subtotal = 0;

        if ($buyNowItem) {
            $produk = Produk::find($buyNowItem['id_produk']);
            if (!$produk) {
                session()->forget('buy_now_item');
                return redirect()->route('index')->with('error', 'Produk tidak ditemukan.');
            }
            $lineTotal = $produk->harga * $buyNowItem['qty'];
            $subtotal += $lineTotal;
            $items[] = (object) [
                'produk'    => $produk,
                'qty'       => $buyNowItem['qty'],
                'lineTotal' => $lineTotal,
            ];
        } else {
            $keranjang = Keranjang::where('id_users', Auth::id())
                ->with('detailKeranjangs.produk')
                ->first();

            if (!$keranjang || $keranjang->detailKeranjangs->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
            }

            foreach ($keranjang->detailKeranjangs as $detail) {
                if ($detail->produk) {
                    $lineTotal = $detail->produk->harga * $detail->qty;
                    $subtotal += $lineTotal;
                    $items[] = (object) [
                        'produk'    => $detail->produk,
                        'qty'       => $detail->qty,
                        'lineTotal' => $lineTotal,
                    ];
                }
            }
        }

        $appliedPromo = $this->appliedPromo();
        $discount     = $appliedPromo ? $this->calculateDiscount($appliedPromo, $subtotal) : 0;
        $alamats    = AlamatUser::where('id_users', Auth::id())
            ->select('id_alamat','id_users','id_desa','label_alamat','nomor_telepon','detail_alamat','is_utama')
            ->with(['desa.kecamatan.kota.provinsi'])
            ->get();
        $ekspedisis = Ekspedisi::select('id_ekspedisi','nama_ekspedisi','biaya_pengiriman')->get();
        
        $promos = Promo::where('tanggal_mulai', '<=', now())
            ->where('tanggal_berakhir', '>=', now())
            ->where('kuota', '>', 0)
            ->get();
        
        return view('customer.checkout', compact('items', 'subtotal', 'discount', 'appliedPromo', 'alamats', 'ekspedisis', 'promos'));
    }

    /**
     * Customer: proses pesanan.
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'id_alamat' => ['required', 'exists:alamat_users,id_alamat'],
            'id_ekspedisi' => ['required', 'exists:ekspedisis,id_ekspedisi'],
            'metode_pembayaran' => ['required', 'string', 'in:Transfer Bank,E-Wallet'],
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'id_alamat.required' => 'Silakan pilih alamat pengiriman.',
            'id_ekspedisi.required' => 'Silakan pilih ekspedisi pengiriman.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
            'bukti_bayar.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_bayar.mimes' => 'Format bukti bayar harus berupa JPG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran file bukti bayar maksimal 5MB.',
        ]);

        $alamatMilikUser = AlamatUser::where('id_users', Auth::id())
            ->where('id_alamat', $request->id_alamat)
            ->exists();

        if (!$alamatMilikUser) {
            return back()->with('error', 'Alamat pengiriman tidak valid.')->withInput();
        }

        $buyNowItem = session('buy_now_item');
        $keranjang = null;
        $ekspedisi  = Ekspedisi::findOrFail($request->id_ekspedisi);
        $subtotal   = 0;
        $orderItems = [];

        if ($buyNowItem) {
            $produk = Produk::find($buyNowItem['id_produk']);
            if (!$produk) {
                return redirect()->route('index')->with('error', 'Produk tidak ditemukan.');
            }
            $qty = $buyNowItem['qty'];
            if ($produk->stok < $qty) {
                return back()->with('error', 'Stok ' . $produk->nama_produk . ' tidak mencukupi.')->withInput();
            }
            $lineTotal  = $produk->harga * $qty;
            $subtotal  += $lineTotal;
            $orderItems[] = [
                'id_produk'  => $produk->id_produk,
                'qty'        => $qty,
                'harga_beli' => $produk->harga,
            ];
        } else {
            $keranjang = Keranjang::where('id_users', Auth::id())
                ->with('detailKeranjangs.produk')
                ->first();

            if (!$keranjang || $keranjang->detailKeranjangs->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
            }

            foreach ($keranjang->detailKeranjangs as $detail) {
                if ($detail->produk) {
                    $produk = $detail->produk;
                    $qty    = $detail->qty;
                    if ($produk->stok < $qty) {
                        return back()
                            ->with('error', 'Stok ' . $produk->nama_produk . ' tidak mencukupi.')
                            ->withInput();
                    }
                    $lineTotal  = $produk->harga * $qty;
                    $subtotal  += $lineTotal;
                    $orderItems[] = [
                        'id_produk'  => $produk->id_produk,
                        'qty'        => $qty,
                        'harga_beli' => $produk->harga,
                    ];
                }
            }
        }

        $ongkir = $ekspedisi->biaya_pengiriman ?? 0;
        $appliedPromo = $this->appliedPromo();
        $discount = $appliedPromo ? $this->calculateDiscount($appliedPromo, $subtotal) : 0;
        $promo = $appliedPromo ?: $this->defaultPromo();
        $totalBayar = max(0, $subtotal - $discount) + $ongkir;

        $errorMessage = null;
        $createdPesanan = DB::transaction(function () use ($request, $subtotal, $discount, $ongkir, $totalBayar, $orderItems, $promo, $appliedPromo, &$errorMessage) {
            foreach ($orderItems as $item) {
                $lockedProduk = Produk::where('id_produk', $item['id_produk'])->lockForUpdate()->first();
                if (!$lockedProduk || $lockedProduk->stok < $item['qty']) {
                    $errorMessage = 'Stok ' . ($lockedProduk->nama_produk ?? 'produk') . ' tidak mencukupi.';
                    return null;
                }
            }

            $lockedPromo = null;
            if ($appliedPromo) {
                $lockedPromo = Promo::where('id_promo', $appliedPromo->id_promo)->lockForUpdate()->first();
                if (!$lockedPromo || $lockedPromo->kuota <= 0) {
                    $errorMessage = 'Kuota voucher promo telah habis.';
                    return null;
                }
            }

            $pesanan = Pesanan::create([
                'id_users' => Auth::id(),
                'id_alamat' => $request->id_alamat,
                'id_promo' => $promo->id_promo,
                'id_ekspedisi' => $request->id_ekspedisi,
                'tanggal_pesan' => now(),
                'subtotal' => $subtotal,
                'diskon' => $discount,
                'no_resi' => '', // diupdate setelah id didapat
                'ongkos_kirim' => $ongkir,
                'total_bayar' => $totalBayar,
                'status_pesanan' => 'menunggu',
            ]);

            $pesanan->update(['no_resi' => 'RESI-' . $pesanan->id_pesanan]);

            $buktiFileName = null;
            if ($request->hasFile('bukti_bayar')) {
                $file = $request->file('bukti_bayar');
                $buktiFileName = 'pay-' . $pesanan->id_pesanan . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('payments', $buktiFileName, 'public');
            }

            \App\Models\Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_bayar' => $buktiFileName,
                'status_konfirmasi' => 0,
            ]);

            if ($lockedPromo) {
                $lockedPromo->decrement('kuota');
            }

            foreach ($orderItems as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $item['id_produk'],
                    'qty' => $item['qty'],
                    'harga_beli' => $item['harga_beli'],
                ]);

                // Kurangi stok
                Produk::where('id_produk', $item['id_produk'])
                    ->decrement('stok', $item['qty']);
            }

            return $pesanan;
        });

        if ($errorMessage !== null || !$createdPesanan) {
            return back()->with('error', $errorMessage ?? 'Pesanan tidak dapat diproses.')->withInput();
        }

        $this->notifyCustomer(
            Auth::id(),
            'Pesanan Berhasil Dibuat',
            'Pesanan ' . $createdPesanan->no_resi . ' sudah diterima dan menunggu verifikasi pembayaran admin.'
        );

        $this->notifyAdmins(
            'Pesanan Baru: ' . $createdPesanan->no_resi,
            'Pesanan baru dari ' . (Auth::user()->nama ?? 'Customer') . ' senilai Rp ' . number_format($createdPesanan->total_bayar, 0, ',', '.') . ' menunggu verifikasi pembayaran.'
        );

        // Kosongkan keranjang di database (jika bukan buy now)
        if ($buyNowItem) {
            session()->forget('buy_now_item');
        } elseif ($keranjang) {
            $keranjang->detailKeranjangs()->delete();
        }
        session()->forget('applied_promo_id');

        return redirect()->route('customer.orders')->with('status', 'Pesanan berhasil dibuat! Pembayaran Anda akan segera diverifikasi oleh admin.');
    }

    public function updatePayment(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_konfirmasi' => ['required', 'integer', 'in:0,1,2'],
        ]);

        if (!$pesanan->pembayaran) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Data pembayaran untuk pesanan ini belum tersedia.');
        }

        if ($pesanan->status_pesanan === 'dibatalkan') {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diverifikasi pembayarannya.');
        }

        if ((int) $pesanan->pembayaran->status_konfirmasi === 1) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Pembayaran yang sudah diverifikasi tidak dapat diubah kembali.');
        }

        DB::transaction(function () use ($pesanan, $data) {
            $pesanan->pembayaran->update($data);

            if ((int) $data['status_konfirmasi'] === 1 && $pesanan->status_pesanan === 'menunggu') {
                $pesanan->update(['status_pesanan' => 'diproses']);
                $this->notifyCustomer(
                    $pesanan->id_users,
                    'Pembayaran Terverifikasi',
                    'Pembayaran untuk pesanan ' . $pesanan->no_resi . ' sudah diverifikasi. Pesanan Anda sedang diproses.'
                );
            } elseif ((int) $data['status_konfirmasi'] === 2) {
                $this->notifyCustomer(
                    $pesanan->id_users,
                    'Pembayaran Ditolak',
                    'Bukti pembayaran untuk pesanan ' . $pesanan->no_resi . ' ditolak. Silakan unggah ulang bukti pembayaran atau <a href="https://wa.me/6285808406486" target="_blank" class="text-primary font-bold hover:underline">Hubungi Admin via WA</a>.'
                );
            }
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('status', 'Status pembayaran pesanan ' . $pesanan->no_resi . ' berhasil diperbarui.');
    }

    /**
     * Admin: upload bukti transfer pengembalian dana (refund) agar customer bisa mengecek dan mengonfirmasi.
     */
    public function markRefunded(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== 'dibatalkan' || !$pesanan->pembayaran || (int) $pesanan->pembayaran->status_konfirmasi !== 3) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Pesanan ini tidak berada dalam status menunggu refund.');
        }

        $validated = $request->validate([
            'bukti_refund' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'catatan_refund' => ['nullable', 'string', 'max:255'],
        ], [
            'bukti_refund.required' => 'Wajib mengunggah bukti transfer pengembalian dana (refund).',
            'bukti_refund.mimes' => 'Format bukti refund harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_refund.max' => 'Ukuran file bukti refund maksimal 5MB.',
            'catatan_refund.max' => 'Catatan refund maksimal 255 karakter.',
        ]);

        $file = $request->file('bukti_refund');
        $refundFilename = 'refund-' . $pesanan->id_pesanan . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('refunds', $refundFilename, 'public');

        $note = trim((string) ($validated['catatan_refund'] ?? ''));
        $refundedAt = now();

        DB::transaction(function () use ($pesanan, $refundFilename, $note, $refundedAt) {
            $pesanan->pembayaran->update([
                'status_konfirmasi' => 4, // Bukti refund terkirim, menunggu konfirmasi customer
                'bukti_refund' => $refundFilename,
                'catatan_refund' => $note !== '' ? $note : 'Dana refund sudah ditransfer oleh Admin.',
                'refund_pada' => $refundedAt,
            ]);

            $this->notifyCustomer(
                $pesanan->id_users,
                'Bukti Refund Dikirim Admin',
                'Admin telah mengunggah bukti transfer refund untuk pesanan ' . $pesanan->no_resi . ' senilai Rp ' . number_format($pesanan->total_bayar, 0, ',', '.') . '. Silakan cek bukti di menu Pesanan Saya dan klik Konfirmasi Dana Diterima.'
            );
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('status', 'Bukti transfer refund pesanan ' . $pesanan->no_resi . ' berhasil dikirim ke customer untuk dikonfirmasi.');
    }

    public function markAdminNotificationsRead()
    {
        Notifikasi::where('id_users', Auth::id())->update(['is_read' => 1]);

        return back()->with('status', 'Semua notifikasi admin ditandai sudah dibaca.');
    }

    private function appliedPromo(): ?Promo
    {
        $promoId = session('applied_promo_id');
        if (!$promoId) {
            return null;
        }

        return Promo::where('id_promo', $promoId)
            ->where('kuota', '>', 0)
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_berakhir', '>=', now())
            ->first();
    }

    private function calculateDiscount(Promo $promo, int $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        if ($promo->tipe_diskon === 'persen') {
            return min($subtotal, (int) floor($subtotal * $promo->nilai_diskon / 100));
        }

        return min($subtotal, (int) $promo->nilai_diskon);
    }

    private function defaultPromo(): Promo
    {
        return Promo::firstOrCreate(
            ['kode_voucher' => 'NO-VOUCHER'],
            [
                'tipe_diskon' => 'nominal',
                'nilai_diskon' => 0,
                'kuota' => 999999,
                'tanggal_mulai' => now()->subYear(),
                'tanggal_berakhir' => now()->addYears(10),
            ]
        );
    }

    private function notifyCustomer(int $userId, string $title, string $message): void
    {
        Notifikasi::create([
            'id_users' => $userId,
            'judul' => $title,
            'pesan' => $message,
            'is_read' => 0,
        ]);
    }

    private function notifyAdmins(string $title, string $message): void
    {
        $rows = User::where('role', 'admin')
            ->pluck('id_users')
            ->map(fn ($adminId) => [
                'id_users' => $adminId,
                'judul' => $title,
                'pesan' => $message,
                'is_read' => 0,
            ])
            ->all();

        if (!empty($rows)) {
            Notifikasi::insert($rows);
        }
    }

    private function statusNotificationTitle(string $status): string
    {
        return match ($status) {
            'dikirim' => 'Pesanan Dikirim',
            'selesai' => 'Pesanan Selesai',
            'diproses' => 'Pesanan Diproses',
            default => 'Status Pesanan Diperbarui',
        };
    }

    private function statusNotificationMessage(Pesanan $pesanan): string
    {
        return match ($pesanan->status_pesanan) {
            'dikirim' => 'Pesanan ' . $pesanan->no_resi . ' sedang dalam proses pengiriman.',
            'selesai' => 'Pesanan ' . $pesanan->no_resi . ' sudah selesai. Terima kasih sudah berbelanja.',
            'diproses' => 'Pesanan ' . $pesanan->no_resi . ' sedang diproses oleh admin.',
            default => 'Status pesanan ' . $pesanan->no_resi . ' telah diperbarui.',
        };
    }
}
