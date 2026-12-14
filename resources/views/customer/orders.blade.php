@extends('layouts.app')

@section('title', 'Pesanan Saya – Elektronik Modern')

@section('head')
@endsection

@section('header')
    @include('partials.header')
@endsection

@section('content')
    <section class="py-8 md:py-[72px] bg-g50 min-h-screen px-4 md:px-8">
        <div class="max-w-[1024px] mx-auto">
            <div class="flex items-center gap-1.5 mb-6 text-[13px]">
                <a href="{{ route('index') }}" class="text-g500 hover:text-primary transition-colors flex items-center gap-1.5"><i class="fi fi-rr-home"></i> Beranda</a> 
                <i class="fi fi-rr-angle-small-right text-g400"></i> 
                <span class="text-g800 font-semibold">Pesanan Saya</span>
            </div>
            
            <div class="mb-8">
                <h1 class="font-heading text-[28px] md:text-[32px] font-extrabold text-g900 mb-2 flex items-center gap-3">
                    <i class="fi fi-rr-box text-primary"></i> Pesanan Saya
                </h1>
                <p class="text-g500 text-[15px]">Riwayat dan status pesanan Anda</p>
            </div>

            <div class="space-y-4">
            @forelse ($pesanans as $pesanan)
                @php
                    $statusClass = match ($pesanan->status_pesanan) {
                        'menunggu'   => 'bg-orange-50 text-orange-600 border-orange-200',
                        'diproses'   => 'bg-blue-50 text-blue-600 border-blue-200',
                        'dikirim'    => 'bg-purple-50 text-purple-600 border-purple-200',
                        'selesai'    => 'bg-green-50 text-green-600 border-green-200',
                        'dibatalkan' => 'bg-red-50 text-red-600 border-red-200',
                        default      => 'bg-g100 text-g600 border-g200',
                    };
                    $statusIcon = match ($pesanan->status_pesanan) {
                        'menunggu'   => 'fi-rr-time-clock',
                        'diproses'   => 'fi-rr-settings',
                        'dikirim'    => 'fi-rr-truck-side',
                        'selesai'    => 'fi-rr-check-circle',
                        'dibatalkan' => 'fi-rr-cross-circle',
                        default      => 'fi-rr-info',
                    };
                    $statusLabel = match ($pesanan->status_pesanan) {
                        'menunggu'   => 'Menunggu',
                        'diproses'   => 'Diproses',
                        'dikirim'    => 'Dikirim',
                        'selesai'    => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        default      => ucfirst($pesanan->status_pesanan),
                    };
                    $paymentStatus = (int) ($pesanan->pembayaran?->status_konfirmasi ?? 0);
                @endphp
                <div class="bg-white rounded-2xl shadow-sm border border-g100 overflow-hidden transition-all hover:shadow-card group">
                    <div class="flex items-center justify-between py-4 px-6 border-b border-g100 flex-wrap gap-3 bg-white">
                        <div>
                            <span class="font-extrabold text-[15px] text-g900">{{ $pesanan->no_resi }}</span>
                            <span class="text-xs font-semibold text-g500 ml-3">{{ \Illuminate\Support\Carbon::parse($pesanan->tanggal_pesan)->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center gap-1.5 {{ $statusClass }} border py-1.5 px-3 rounded-full text-xs font-bold tracking-wide uppercase">
                                <i class="fi {{ $statusIcon }}"></i> {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                    <div class="py-2 px-6">
                        @foreach ($pesanan->detailPesanans as $detail)
                            <div class="flex items-center gap-4 py-3 border-b border-g100 last:border-none">
                                @if ($detail->produk)
                                    <div class="w-14 h-14 rounded-xl bg-g50 border border-g100 p-1 flex items-center justify-center shrink-0">
                                        @if($detail->produk->gambar)
                                            <img src="{{ asset('storage/products/' . $detail->produk->gambar) }}" alt="{{ $detail->produk->nama_produk }}" loading="lazy" decoding="async" class="w-full h-full object-contain mix-blend-multiply">
                                        @else
                                            <i class="fi fi-rr-picture text-xl text-g300"></i>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[13px] font-bold text-g800 line-clamp-1 mb-0.5">{{ $detail->produk->nama_produk }}</div>
                                        <div class="text-xs font-semibold text-g500">{{ $detail->qty }} × Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="font-heading font-extrabold text-primary text-[14px] whitespace-nowrap pl-4">
                                        Rp {{ number_format($detail->harga_beli * $detail->qty, 0, ',', '.') }}
                                    </div>
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-g50 border border-g100 p-1 flex items-center justify-center shrink-0 text-g300 text-xl"><i class="fi fi-rr-ban"></i></div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[13px] font-bold text-g500 italic mb-0.5">Produk tidak tersedia</div>
                                        <div class="text-xs font-semibold text-g400">{{ $detail->qty }} item</div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between py-4 px-6 bg-g50 border-t border-g100 flex-wrap gap-4">
                        <div class="flex flex-col gap-4">
                            <div>
                                <span class="text-xs font-bold text-g500 uppercase tracking-widest mb-1 block">Pengiriman</span>
                                <span class="text-[13px] font-semibold text-g800 flex items-center gap-1.5"><i class="fi fi-rr-truck-side text-g400"></i> {{ $pesanan->ekspedisi->nama_ekspedisi ?? '-' }} <span class="text-g400 mx-1">•</span> Rp {{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</span>
                            </div>
                            
                            <div class="space-y-1">
                                <span class="text-xs font-bold text-g500 uppercase tracking-widest mb-1 block">Rincian Pembayaran</span>
                                <div class="flex flex-col gap-0.5 text-[13px]">
                                    <div class="flex justify-between w-48 text-g600">
                                        <span>Subtotal</span>
                                        <span class="font-semibold">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    @if($pesanan->diskon > 0)
                                    <div class="flex flex-col gap-0.5 w-48 text-red-500">
                                        <div class="flex justify-between items-center">
                                            <span>Diskon 
                                                @if($pesanan->promo && $pesanan->promo->kode_voucher !== 'NO-VOUCHER')
                                                    <span class="text-[10px] font-bold bg-red-100 px-1.5 py-0.5 rounded ml-1">{{ $pesanan->promo->kode_voucher }}</span>
                                                    <span class="text-[11px]">
                                                        ({{ $pesanan->promo->tipe_diskon === 'persen' ? $pesanan->promo->nilai_diskon . '%' : 'Rp ' . number_format($pesanan->promo->nilai_diskon, 0, ',', '.') }})
                                                    </span>
                                                @endif
                                            </span>
                                            <span class="font-semibold">- Rp {{ number_format($pesanan->diskon, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="flex justify-between w-48 text-g600">
                                        <span>Ongkos Kirim</span>
                                        <span class="font-semibold">Rp {{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-g500 uppercase tracking-widest mb-1">Total Bayar</div>
                            <div class="font-heading text-xl font-extrabold text-primary mb-2">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</div>

                            @if($pesanan->pembayaran)
                                <div class="mb-2">
                                    @if($pesanan->status_pesanan === 'dibatalkan')
                                        @if($paymentStatus === 3)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200 py-1 px-2.5 rounded-full"><i class="fi fi-rr-rotate-left"></i> Menunggu Refund Admin</span>
                                        @elseif($paymentStatus === 4)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-50 border border-blue-200 py-1 px-2.5 rounded-full"><i class="fi fi-rr-document"></i> Bukti Refund Terkirim</span>
                                        @elseif($paymentStatus === 5)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-green-600 bg-green-50 border border-green-200 py-1 px-2.5 rounded-full"><i class="fi fi-rr-check-circle"></i> Refund Selesai & Dikonfirmasi</span>
                                        @endif
                                    @elseif($paymentStatus === 1)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-green-600 bg-green-50 border border-green-200 py-1 px-2.5 rounded-full"><i class="fi fi-rr-check"></i> Pembayaran Terverifikasi</span>
                                    @elseif($paymentStatus === 2)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-600 bg-red-50 border border-red-200 py-1 px-2.5 rounded-full"><i class="fi fi-rr-cross-small"></i> Bukti Pembayaran Ditolak</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-orange-600 bg-orange-50 border border-orange-200 py-1 px-2.5 rounded-full"><i class="fi fi-rr-time-fast"></i> Menunggu Verifikasi Bayar</span>
                                    @endif
                                </div>
                            @endif

                            @if($pesanan->status_pesanan === 'dibatalkan' && $pesanan->pembayaran)
                                <div class="mb-2 text-[11px] font-semibold text-g600 space-y-0.5">
                                    @if($pesanan->pembayaran->rekening_refund)
                                        <div>Tujuan Refund: <span class="text-g800 font-bold">{{ $pesanan->pembayaran->rekening_refund }}</span></div>
                                    @endif
                                    @if($pesanan->pembayaran->alasan_batal)
                                        <div class="text-g500 italic">Alasan: "{{ $pesanan->pembayaran->alasan_batal }}"</div>
                                    @endif
                                    @if($pesanan->pembayaran->catatan_refund && in_array($paymentStatus, [4, 5], true))
                                        <div class="text-blue-700">Catatan Admin: "{{ $pesanan->pembayaran->catatan_refund }}"</div>
                                    @endif
                                    @if($pesanan->pembayaran->bukti_refund)
                                        <a href="{{ asset('storage/refunds/' . $pesanan->pembayaran->bukti_refund) }}" target="_blank" class="text-primary font-bold hover:underline inline-flex items-center gap-1 mt-0.5">
                                            <i class="fi fi-rr-document"></i> Lihat Bukti Transfer Refund
                                        </a>
                                    @endif
                                </div>
                            @endif

                            @if($pesanan->status_pesanan === 'selesai' && $pesanan->diterima_pada)
                                <div class="mb-2 text-[11px] font-semibold text-g600">
                                    <div>Diterima pada {{ \Illuminate\Support\Carbon::parse($pesanan->diterima_pada)->format('d M Y, H:i') }}</div>
                                    @if($pesanan->catatan_penerimaan)
                                        <div class="text-g500 italic">"{{ $pesanan->catatan_penerimaan }}"</div>
                                    @endif
                                    @if($pesanan->bukti_penerimaan)
                                        <a href="{{ asset('storage/receipts/' . $pesanan->bukti_penerimaan) }}" target="_blank" class="text-primary font-bold hover:underline inline-flex items-center gap-1 mt-0.5">
                                            <i class="fi fi-rr-picture"></i> Lihat Foto Penerimaan
                                        </a>
                                    @endif
                                </div>
                            @endif

                            <div class="flex flex-wrap justify-end gap-2">
                                @if ($pesanan->status_pesanan === 'dibatalkan' && $paymentStatus === 3)
                                    <a href="https://wa.me/6285808406486?text={{ urlencode('Halo Admin Elektronik Modern, saya membatalkan pesanan ' . $pesanan->no_resi . ' dengan tujuan refund ' . ($pesanan->pembayaran?->rekening_refund ?? '-') . '.') }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl font-bold text-[12px] bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-600 hover:text-white transition-all">
                                        <i class="fi fi-rr-comment-alt"></i> Tanya Admin via WA
                                    </a>
                                @endif

                                @if ($pesanan->status_pesanan === 'dibatalkan' && $paymentStatus === 4)
                                    <form action="{{ route('customer.orders.confirmRefund', $pesanan) }}" method="POST" onsubmit="event.preventDefault(); window.confirmDelete(this, 'Pastikan Anda sudah mengecek bukti transfer refund dan dana benar-benar masuk ke rekening Anda.');">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl font-bold text-[12px] bg-green-500 text-white shadow-sm hover:bg-green-600 transition-all cursor-pointer">
                                            <i class="fi fi-rr-check-circle"></i> Konfirmasi Dana Masuk
                                        </button>
                                    </form>
                                    <a href="https://wa.me/6285808406486?text={{ urlencode('Halo Admin, saya sudah cek bukti refund pesanan ' . $pesanan->no_resi . ' tetapi dana belum masuk ke ' . ($pesanan->pembayaran?->rekening_refund ?? 'rekening saya') . '.') }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl font-bold text-[12px] bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white transition-all">
                                        <i class="fi fi-rr-comment-alt"></i> Dana Belum Masuk? WA
                                    </a>
                                @endif

                                @if ($pesanan->status_pesanan === 'menunggu' && $paymentStatus === 2)
                                    <form action="{{ route('customer.orders.reuploadPayment', $pesanan) }}" method="POST" enctype="multipart/form-data" class="inline-flex items-center gap-2">
                                        @csrf
                                        <input type="file" name="bukti_bayar" accept="image/*,.pdf" required onchange="this.form.submit()" class="hidden" id="reupload-{{ $pesanan->id_pesanan }}">
                                        <button type="button" onclick="document.getElementById('reupload-{{ $pesanan->id_pesanan }}').click()" class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl font-bold text-[12px] bg-primary text-white shadow-sm hover:bg-primary-dark transition-all cursor-pointer">
                                            <i class="fi fi-rr-cloud-upload"></i> Upload Ulang Bukti
                                        </button>
                                    </form>
                                @endif

                                @if ($pesanan->status_pesanan === 'menunggu' && $paymentStatus !== 1)
                                    @php $needsRefundAccount = ($pesanan->pembayaran && !empty($pesanan->pembayaran->bukti_bayar) && $paymentStatus === 0) ? '1' : '0'; @endphp
                                    <button type="button"
                                        onclick="openCancelOrderModal('{{ route('customer.orders.cancel', $pesanan) }}', '{{ $pesanan->no_resi }}', '{{ $needsRefundAccount }}')"
                                        class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl font-bold text-[12px] bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white transition-all cursor-pointer">
                                        <i class="fi fi-rr-ban"></i> Batalkan Pesanan
                                    </button>
                                @endif

                                @if ($pesanan->status_pesanan === 'dikirim')
                                    <button type="button"
                                        onclick="openCompleteOrderModal('{{ route('customer.orders.complete', $pesanan) }}', '{{ $pesanan->no_resi }}')"
                                        class="inline-flex items-center gap-2 py-2 px-4 rounded-xl font-bold text-[13px] bg-green-500 text-white shadow-sm hover:bg-green-600 transition-all cursor-pointer">
                                        <i class="fi fi-rr-check-circle"></i> Pesanan Selesai
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-g100 p-12 text-center mt-5">
                    <div class="text-[64px] text-g300 mb-4 inline-flex justify-center"><i class="fi fi-rr-box"></i></div>
                    <h3 class="font-heading text-xl font-extrabold text-g800 mb-2">Belum Ada Pesanan</h3>
                    <p class="text-g500 text-sm mb-6 max-w-sm mx-auto">Yuk mulai belanja produk elektronik berkualitas di Elektronik Modern!</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 py-3 px-6 rounded-full font-bold text-[15px] bg-primary text-white shadow-[0_4px_12px_rgba(26,92,255,0.3)] hover:bg-primary-dark hover:-translate-y-px transition-all">
                        <i class="fi fi-rr-shopping-bag"></i> Belanja Sekarang
                    </a>
                </div>
            @endforelse
            </div>
            
            @if($pesanans->hasPages())
            <div class="mt-8 flex justify-center w-full overflow-hidden">
                <div class="inline-flex max-w-full bg-white rounded-xl shadow-sm border border-g200 p-1">
                    {{ $pesanans->links('pagination::tailwind') }}
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Modal Batalkan Pesanan & Tujuan Refund -->
    <div id="cancelOrderModal" class="hidden fixed inset-0 z-50 bg-g900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-g100 w-full max-w-md overflow-hidden">
            <div class="p-6 border-b border-g100 flex justify-between items-center">
                <h3 class="font-heading text-[17px] font-extrabold text-g900 flex items-center gap-2">
                    <i class="fi fi-rr-ban text-red-500"></i> Batalkan Pesanan
                </h3>
                <button type="button" onclick="closeCancelOrderModal()" class="w-8 h-8 rounded-lg bg-g100 text-g600 hover:bg-g200 flex items-center justify-center cursor-pointer">
                    <i class="fi fi-rr-cross-small text-lg"></i>
                </button>
            </div>
            <form id="cancelOrderForm" method="POST" action="#" class="p-6">
                @csrf
                <div class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-3 mb-4">
                    Pesanan <strong id="cancelOrderResi" class="text-g900"></strong> akan dibatalkan dan stok produk otomatis dikembalikan.
                    <span id="cancelRefundHint" class="block mt-1">Masukkan rekening Bank / E-Wallet tujuan agar Admin bisa mentransfer balik dana dan mengirim bukti transfernya ke Anda.</span>
                </div>

                <div class="space-y-4 mb-6">
                    <div id="cancelRekeningGroup">
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Rekening / E-Wallet Tujuan Refund</label>
                        <input id="cancel_rekening_refund" name="rekening_refund" placeholder="Contoh: BRI 0026-xxxx a.n. Budi / DANA 0858xxxx"
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Alasan Pembatalan (Opsional)</label>
                        <textarea name="alasan_batal" rows="2" placeholder="Contoh: Salah pilih alamat pengiriman / ingin ganti varian"
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeCancelOrderModal()" class="py-2.5 px-5 bg-white text-g700 border-[1.5px] border-g200 rounded-lg font-bold text-[13px] hover:border-primary hover:text-primary transition-all cursor-pointer">
                        Tutup
                    </button>
                    <button type="submit" class="inline-flex py-2.5 px-5 bg-red-500 text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-red-600 transition-all items-center gap-2 cursor-pointer">
                        <i class="fi fi-rr-ban"></i> Konfirmasi Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Paket Diterima -->
    <div id="completeOrderModal" class="hidden fixed inset-0 z-50 bg-g900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-g100 w-full max-w-md overflow-hidden">
            <div class="p-6 border-b border-g100 flex justify-between items-center">
                <h3 class="font-heading text-[17px] font-extrabold text-g900 flex items-center gap-2">
                    <i class="fi fi-rr-box-check text-green-600"></i> Konfirmasi Paket Diterima
                </h3>
                <button type="button" onclick="closeCompleteOrderModal()" class="w-8 h-8 rounded-lg bg-g100 text-g600 hover:bg-g200 flex items-center justify-center cursor-pointer">
                    <i class="fi fi-rr-cross-small text-lg"></i>
                </button>
            </div>
            <form id="completeOrderForm" method="POST" action="#" enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="text-xs font-semibold text-g600 bg-green-50 border border-green-200 rounded-xl p-3 mb-4">
                    Konfirmasi untuk <strong id="completeOrderResi" class="text-g900"></strong> akan memberi tahu Admin bahwa paket sudah sampai di alamat Anda.
                </div>

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Catatan Penerimaan (Opsional)</label>
                        <textarea name="catatan_penerimaan" rows="2" placeholder="Contoh: Paket sampai aman, barang berfungsi dengan baik"
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white"></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Foto Bukti Paket Tiba (Opsional)</label>
                        <input type="file" name="bukti_penerimaan" accept="image/*"
                            class="w-full py-2 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[12px] font-semibold text-g800 bg-g50 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[11px] file:font-bold file:bg-green-100 file:text-green-700">
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeCompleteOrderModal()" class="py-2.5 px-5 bg-white text-g700 border-[1.5px] border-g200 rounded-lg font-bold text-[13px] hover:border-primary hover:text-primary transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex py-2.5 px-5 bg-green-500 text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-green-600 transition-all items-center gap-2 cursor-pointer">
                        <i class="fi fi-rr-check-circle"></i> Ya, Paket Sudah Diterima
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openCancelOrderModal(actionUrl, noResi, needsRekening) {
            document.getElementById('cancelOrderForm').action = actionUrl;
            document.getElementById('cancelOrderResi').textContent = noResi;
            const rekGroup = document.getElementById('cancelRekeningGroup');
            const rekInput = document.getElementById('cancel_rekening_refund');
            const hint = document.getElementById('cancelRefundHint');

            if (needsRekening === '1') {
                rekGroup.classList.remove('hidden');
                rekInput.setAttribute('required', 'required');
                hint.classList.remove('hidden');
            } else {
                rekGroup.classList.add('hidden');
                rekInput.removeAttribute('required');
                rekInput.value = '';
                hint.classList.add('hidden');
            }

            const modal = document.getElementById('cancelOrderModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCancelOrderModal() {
            const modal = document.getElementById('cancelOrderModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openCompleteOrderModal(actionUrl, noResi) {
            document.getElementById('completeOrderForm').action = actionUrl;
            document.getElementById('completeOrderResi').textContent = noResi;
            const modal = document.getElementById('completeOrderModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCompleteOrderModal() {
            const modal = document.getElementById('completeOrderModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endpush
@endsection
