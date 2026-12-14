@extends('layouts.app')

@section('title', 'Kelola Pesanan – Admin Elektronik Modern')

@section('head')
@endsection

@section('header')
@endsection

@section('content')
    <div class="flex flex-col md:flex-row min-h-screen bg-g50">
        @include('partials.admin-sidebar')

        <div class="flex-1 w-full min-w-0 flex flex-col p-6 md:p-8 overflow-y-auto h-screen relative">
            <div class="flex justify-between items-center mb-6 pt-12 md:pt-0">
                <h1 class="font-heading text-[24px] font-extrabold text-g900">Kelola Pesanan</h1>
            </div>

            @if(($jumlahPerluRefund ?? 0) > 0)
                <div class="mb-6 bg-primary-light/60 border border-primary/20 border-l-4 border-l-primary rounded-2xl p-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 text-g800 text-[13px] font-semibold">
                        <i class="fi fi-rr-info text-lg text-primary"></i>
                        <span>Ada <strong>{{ $jumlahPerluRefund }} pesanan dibatalkan</strong> dengan bukti transfer terunggah yang menunggu pengiriman bukti refund dari Admin.</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-blue-50 text-blue-600"><i class="fi fi-rr-time-fast"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Menunggu</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $jumlahMenunggu }}</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-blue-50 text-blue-600"><i class="fi fi-rr-settings"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Diproses</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $jumlahDiproses }}</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-teal-50 text-teal-600"><i class="fi fi-rr-truck-side"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Dikirim</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $jumlahDikirim }}</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-green-50 text-green-600"><i class="fi fi-rr-check-circle"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Selesai</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $jumlahSelesai }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-g100">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-document text-primary"></i> Daftar Pesanan
                    </h3>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[1000px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">No. Resi</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Pelanggan</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Total</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Bukti Bayar</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Status</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesanans as $pesanan)
                                @php
                                    $statusLabel = match ($pesanan->status_pesanan) {
                                        'diproses'   => 'Diproses',
                                        'dikirim'    => 'Dikirim',
                                        'selesai'    => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan',
                                        default      => 'Menunggu',
                                    };
                                    $statusClass = match ($pesanan->status_pesanan) {
                                        'diproses'   => 'bg-blue-50 text-blue-600 border-blue-200',
                                        'dikirim'    => 'bg-purple-50 text-purple-600 border-purple-200',
                                        'selesai'    => 'bg-green-50 text-green-600 border-green-200',
                                        'dibatalkan' => 'bg-red-50 text-red-600 border-red-200',
                                        default      => 'bg-orange-50 text-orange-600 border-orange-200',
                                    };
                                    $buktiAda = !empty($pesanan->pembayaran?->bukti_bayar);
                                    $paymentStatus = (int) ($pesanan->pembayaran?->status_konfirmasi ?? 0);
                                    $paymentLabel = match ($paymentStatus) {
                                        1 => 'Terverifikasi',
                                        2 => 'Ditolak',
                                        3 => 'Menunggu Refund',
                                        4 => 'Bukti Refund Terkirim',
                                        5 => 'Refund Diterima Customer',
                                        default => 'Menunggu',
                                    };
                                    $paymentClass = match ($paymentStatus) {
                                        1 => 'bg-green-50 text-green-600 border-green-200',
                                        2 => 'bg-red-50 text-red-600 border-red-200',
                                        3 => 'bg-orange-50 text-orange-600 border-orange-200',
                                        4 => 'bg-blue-50 text-blue-600 border-blue-200',
                                        5 => 'bg-green-50 text-green-600 border-green-200',
                                        default => 'bg-orange-50 text-orange-600 border-orange-200',
                                    };
                                    $buktiExt = $buktiAda ? strtolower(pathinfo($pesanan->pembayaran->bukti_bayar, PATHINFO_EXTENSION)) : '';
                                @endphp
                                <tr class="group hover:bg-g50/50 transition-colors">
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-extrabold text-g900 text-[14px]">{{ $pesanan->no_resi }}</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-bold text-g800 text-[13px] mb-1">{{ $pesanan->user->nama ?? '-' }}</div>
                                        <div class="font-semibold text-g400 text-[11px] mb-2">
                                            {{ \Illuminate\Support\Carbon::parse($pesanan->tanggal_pesan)->format('d M Y, H:i') }}
                                        </div>
                                        <div class="text-[11px] font-medium text-g500 space-y-0.5">
                                            @foreach($pesanan->detailPesanans as $detail)
                                                <div class="flex items-center gap-1.5"><i class="fi fi-rr-minus-small"></i> {{ $detail->produk->nama_produk ?? 'Produk Dihapus' }} (x{{ $detail->qty }})</div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-heading font-extrabold text-primary text-[15px] whitespace-nowrap">
                                            Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        @if ($buktiAda)
                                            <div class="flex flex-col gap-2 items-start">
                                                @if ($buktiExt === 'pdf')
                                                    <a href="{{ asset('storage/payments/' . $pesanan->pembayaran->bukti_bayar) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 border border-blue-200 py-1 px-2.5 rounded-lg text-[11px] font-extrabold tracking-widest uppercase hover:bg-blue-100 transition-colors">
                                                        <i class="fi fi-rr-document"></i> PDF
                                                    </a>
                                                @else
                                                    <a href="{{ asset('storage/payments/' . $pesanan->pembayaran->bukti_bayar) }}" target="_blank" title="Lihat Bukti Bayar" class="block overflow-hidden rounded-lg border-2 border-green-200 hover:border-green-400 transition-colors">
                                                        <img src="{{ asset('storage/payments/' . $pesanan->pembayaran->bukti_bayar) }}" alt="Bukti Bayar" class="w-12 h-12 object-cover" loading="lazy" decoding="async">
                                                    </a>
                                                @endif
                                                <span class="inline-flex items-center {{ $paymentClass }} border py-1 px-2 rounded text-[10px] font-bold tracking-wider">{{ $paymentLabel }}</span>

                                                @if ($pesanan->status_pesanan === 'dibatalkan')
                                                    @if($pesanan->pembayaran?->rekening_refund)
                                                        <div class="text-[11px] font-medium text-g700 max-w-[200px]">
                                                            <span class="text-g500">Tujuan:</span> {{ $pesanan->pembayaran->rekening_refund }}
                                                        </div>
                                                    @endif
                                                    @if($pesanan->pembayaran?->alasan_batal)
                                                        <div class="text-[11px] text-g500 max-w-[200px]">{{ $pesanan->pembayaran->alasan_batal }}</div>
                                                    @endif
                                                    @if ($paymentStatus === 3)
                                                        <button type="button"
                                                            onclick="openAdminRefundModal(this)"
                                                            data-action="{{ route('admin.orders.markRefunded', $pesanan) }}"
                                                            data-resi="{{ $pesanan->no_resi }}"
                                                            data-nominal="Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}"
                                                            data-rekening="{{ $pesanan->pembayaran?->rekening_refund ?? '-' }}"
                                                            data-alasan="{{ $pesanan->pembayaran?->alasan_batal ?? '-' }}"
                                                            class="inline-flex py-1.5 px-3 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg text-[11px] font-bold hover:bg-blue-600 hover:text-white transition-colors cursor-pointer items-center gap-1 mt-1">
                                                            <i class="fi fi-rr-cloud-upload"></i> Upload Bukti Refund
                                                        </button>
                                                    @elseif (in_array($paymentStatus, [4, 5], true) && $pesanan->pembayaran?->bukti_refund)
                                                        <a href="{{ asset('storage/refunds/' . $pesanan->pembayaran->bukti_refund) }}" target="_blank" class="text-[11px] font-bold text-primary hover:underline inline-flex items-center gap-1">
                                                            <i class="fi fi-rr-document"></i> Lihat Bukti Refund
                                                        </a>
                                                        @if($paymentStatus === 4)
                                                            <span class="text-[11px] font-medium text-g500">Menunggu konfirmasi customer</span>
                                                        @elseif($pesanan->pembayaran->refund_pada)
                                                            <span class="text-[11px] font-medium text-green-600">Dikonfirmasi customer</span>
                                                        @endif
                                                    @endif
                                                @elseif ($paymentStatus === 1)
                                                    <div class="text-[10px] font-bold text-g500 uppercase tracking-widest flex items-center gap-1 mt-1"><i class="fi fi-rr-check"></i> Final</div>
                                                @else
                                                    <div class="flex gap-2 mt-1">
                                                        <form method="POST" action="{{ route('admin.orders.updatePayment', $pesanan) }}" class="m-0">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status_konfirmasi" value="1">
                                                            <button type="submit" class="inline-flex py-1 px-2 bg-green-50 text-green-600 border border-green-200 rounded text-[11px] font-bold hover:bg-green-600 hover:text-white transition-colors">Verifikasi</button>
                                                        </form>
                                                        <form method="POST" action="{{ route('admin.orders.updatePayment', $pesanan) }}" class="m-0">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status_konfirmasi" value="2">
                                                            <button type="submit" class="inline-flex py-1 px-2 bg-red-50 text-red-600 border border-red-200 rounded text-[11px] font-bold hover:bg-red-600 hover:text-white transition-colors">Tolak</button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-orange-50 border-2 border-orange-200 flex items-center justify-center text-orange-400 text-sm font-extrabold" title="Belum Dibayar">
                                                404
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center {{ $statusClass }} border py-1 px-2.5 rounded text-[11px] font-extrabold tracking-widest uppercase">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        @if ($pesanan->status_pesanan === 'dibatalkan')
                                            <span class="inline-flex items-center gap-1.5 text-[12px] font-bold text-red-600 bg-red-50 py-1.5 px-3 rounded-lg"><i class="fi fi-rr-ban"></i> Dibatalkan</span>
                                        @elseif ($pesanan->status_pesanan !== 'selesai')
                                            <form method="POST" action="{{ route('admin.orders.updateStatus', $pesanan) }}" class="m-0">
                                                @csrf @method('PATCH')
                                                <div class="flex gap-2 items-center">
                                                    @php
                                                        $nextStatus = match ($pesanan->status_pesanan) {
                                                            'menunggu' => 'diproses',
                                                            'diproses' => 'dikirim',
                                                            'dikirim'  => 'selesai',
                                                            default    => null,
                                                        };
                                                        $nextLabel = match ($nextStatus) {
                                                            'diproses' => '<i class="fi fi-rr-settings mt-0.5"></i> Proses',
                                                            'dikirim'  => '<i class="fi fi-rr-truck-side mt-0.5"></i> Kirim',
                                                            'selesai'  => '<i class="fi fi-rr-check-circle mt-0.5"></i> Selesai',
                                                            default    => '',
                                                        };
                                                    @endphp
                                                    @if ($nextStatus)
                                                        @if ($nextStatus === 'selesai')
                                                            <button type="button" disabled class="inline-flex py-1.5 px-3 bg-g100 text-g400 border border-g200 rounded-lg font-bold text-[12px] cursor-not-allowed items-center gap-1.5" title="Hanya customer yang dapat menyelesaikan pesanan">
                                                                {!! $nextLabel !!}
                                                            </button>
                                                        @else
                                                            <input type="hidden" name="status_pesanan" value="{{ $nextStatus }}">
                                                            <button type="submit" class="inline-flex py-1.5 px-3 bg-blue-50 text-blue-600 border border-blue-100 rounded-lg font-bold text-[12px] hover:bg-blue-600 hover:text-white transition-colors items-center gap-1.5">
                                                                {!! $nextLabel !!}
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </form>
                                        @else
                                            <div class="flex flex-col gap-1 items-start">
                                                <span class="inline-flex items-center gap-1.5 text-[12px] font-bold text-green-600 bg-green-50 py-1 px-2.5 rounded-lg">
                                                    <i class="fi fi-rr-check-circle"></i> Diterima Customer
                                                </span>
                                                @if($pesanan->diterima_pada)
                                                    <span class="text-[11px] font-semibold text-g500">{{ \Illuminate\Support\Carbon::parse($pesanan->diterima_pada)->format('d M Y, H:i') }}</span>
                                                @endif
                                                @if($pesanan->catatan_penerimaan)
                                                    <span class="text-[11px] text-g600 italic max-w-[180px] line-clamp-2">"{{ $pesanan->catatan_penerimaan }}"</span>
                                                @endif
                                                @if($pesanan->bukti_penerimaan)
                                                    <a href="{{ asset('storage/receipts/' . $pesanan->bukti_penerimaan) }}" target="_blank" class="text-[11px] font-bold text-primary hover:underline inline-flex items-center gap-1">
                                                        <i class="fi fi-rr-picture"></i> Foto Terima
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-g500 font-semibold text-[13px]">
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pesanans->hasPages())
                <div class="p-6 border-t border-g100 flex justify-center w-full overflow-hidden">
                    <div class="inline-flex max-w-full bg-white rounded-xl shadow-sm border border-g200 p-1">
                        {{ $pesanans->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Upload Bukti Transfer Refund Admin -->
    <div id="adminRefundModal" onclick="if (event.target === this) closeAdminRefundModal()" class="hidden fixed inset-0 z-[1050] bg-dark/60 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-card-lg border border-g100 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-g100 flex justify-between items-center">
                <div>
                    <h3 class="font-heading text-[18px] font-extrabold text-g900">Upload Bukti Transfer Refund</h3>
                    <p class="text-[13px] text-g500 mt-0.5">Kirim bukti transfer pengembalian dana untuk pesanan <strong id="refundModalResi" class="text-g800"></strong>.</p>
                </div>
                <button type="button" onclick="closeAdminRefundModal()" class="w-9 h-9 rounded-xl bg-g50 text-g500 hover:bg-g100 hover:text-g800 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fi fi-rr-cross-small text-lg"></i>
                </button>
            </div>
            <form id="adminRefundForm" method="POST" action="#" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PATCH')

                <div class="bg-primary-light/60 border border-primary/20 border-l-4 border-l-primary rounded-xl p-4 text-[13px] space-y-1 mb-5">
                    <div>Nominal Refund: <strong id="refundModalNominal" class="text-primary"></strong></div>
                    <div>Rekening Tujuan: <strong id="refundModalRekening" class="text-g900"></strong></div>
                    <div class="text-g600">Alasan Batal: <span id="refundModalAlasan"></span></div>
                </div>

                <div class="space-y-4 mb-6">
                    <div>
                        <x-label for="admin_bukti_refund">Bukti Transfer Refund (Wajib)</x-label>
                        <input id="admin_bukti_refund" type="file" name="bukti_refund" accept="image/*,.pdf" required
                            class="w-full py-2.5 px-3.5 border-[1.5px] border-g200 rounded-xl outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-bold file:bg-primary-light file:text-primary hover:file:bg-primary/20">
                    </div>
                    <div>
                        <x-label for="admin_catatan_refund">Catatan Admin (Opsional)</x-label>
                        <x-textarea id="admin_catatan_refund" name="catatan_refund" rows="2" placeholder="Contoh: Dana sudah ditransfer via BRImo ke rekening tujuan" />
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2 border-t border-g100">
                    <x-button type="button" variant="outline" onclick="closeAdminRefundModal()" class="py-2.5 px-5 text-[14px] cursor-pointer">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" class="py-2.5 px-5 text-[14px] cursor-pointer">
                        <i class="fi fi-rr-paper-plane"></i> Kirim Bukti Refund
                    </x-button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openAdminRefundModal(btn) {
            document.getElementById('adminRefundForm').action = btn.dataset.action;
            document.getElementById('refundModalResi').textContent = btn.dataset.resi || '-';
            document.getElementById('refundModalNominal').textContent = btn.dataset.nominal || '-';
            document.getElementById('refundModalRekening').textContent = btn.dataset.rekening || '-';
            document.getElementById('refundModalAlasan').textContent = btn.dataset.alasan || '-';

            const modal = document.getElementById('adminRefundModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAdminRefundModal() {
            const modal = document.getElementById('adminRefundModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endpush
@endsection
