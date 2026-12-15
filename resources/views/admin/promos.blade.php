@extends('layouts.app')

@section('title', 'Kelola Promo - Admin Elektronik Modern')

@section('head')
@endsection

@section('header')
@endsection

@section('content')
    <div class="flex flex-col md:flex-row min-h-screen bg-g50">
        @include('partials.admin-sidebar')

        @php
            $openCreatePromo = old('_form_mode') === 'create' && $errors->any();
            $openEditPromo = old('_form_mode') === 'edit' && $errors->any();
        @endphp
        <div class="flex-1 w-full min-w-0 flex flex-col p-6 md:p-8 overflow-y-auto h-screen relative">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8 pt-12 md:pt-0">
                <h1 class="font-heading text-[24px] font-extrabold text-g900">Kelola Promo</h1>
                <button type="button" onclick="toggleAddPromoForm()"
                    class="inline-flex py-2.5 px-5 bg-primary text-white rounded-xl font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center gap-2 cursor-pointer">
                    <i class="fi fi-rr-plus"></i> Tambah Promo
                </button>
            </div>

            <div id="addPromoCard" class="{{ $openCreatePromo ? '' : 'hidden ' }}bg-white rounded-2xl shadow-sm border border-g100 mb-8">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-badge-percent text-primary"></i> Tambah Promo
                    </h3>
                    <button type="button" onclick="toggleAddPromoForm(false)" class="text-xs font-bold text-g500 hover:text-g800 px-3 py-1.5 rounded-lg border border-g200 hover:bg-g50 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.promos.store') }}" class="p-6">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">
                    <div class="grid grid-cols-1 md:grid-cols-[1.2fr_1fr_1fr_1fr] gap-4 mb-4">
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Kode Voucher</label>
                            <input name="kode_voucher" value="{{ $openCreatePromo ? old('kode_voucher') : '' }}" required placeholder="HEMAT50"
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-bold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 uppercase placeholder:normal-case">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Tipe Diskon</label>
                            <select name="tipe_diskon" required
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 cursor-pointer">
                                <option value="persen" @selected($openCreatePromo && old('tipe_diskon') === 'persen')>Persen (%)</option>
                                <option value="nominal" @selected($openCreatePromo && old('tipe_diskon') === 'nominal')>Nominal (Rp)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Nilai Diskon</label>
                            <input type="number" name="nilai_diskon" min="1" value="{{ $openCreatePromo ? old('nilai_diskon') : '' }}" required
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Kuota</label>
                            <input type="number" name="kuota" min="0" value="{{ $openCreatePromo ? old('kuota', 10) : 10 }}" required
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-4 items-end">
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Tanggal Mulai</label>
                            <input type="datetime-local" name="tanggal_mulai" value="{{ $openCreatePromo ? old('tanggal_mulai') : '' }}" required
                                min="{{ now()->format('Y-m-d\TH:i') }}"
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Tanggal Berakhir</label>
                            <input type="datetime-local" name="tanggal_berakhir" value="{{ $openCreatePromo ? old('tanggal_berakhir') : '' }}"
                                required min="{{ now()->format('Y-m-d\TH:i') }}"
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <button type="submit" class="inline-flex py-2.5 px-5 bg-primary text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center justify-center gap-2 h-[42px]">
                            <i class="fi fi-rr-disk"></i> Simpan Promo
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-g100">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-ticket text-primary"></i> Daftar Promo
                    </h3>
                    <span class="inline-flex items-center bg-blue-50 text-blue-600 border border-blue-200 py-1 px-2.5 rounded text-[11px] font-extrabold tracking-widest uppercase">{{ $promos->count() }} promo</span>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[900px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Kode</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Diskon</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Periode</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Kuota</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Status</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($promos as $promo)
                                @php
                                    $mulai = \Illuminate\Support\Carbon::parse($promo->tanggal_mulai);
                                    $akhir = \Illuminate\Support\Carbon::parse($promo->tanggal_berakhir);
                                    $aktif = $promo->kuota > 0 &&
                                        now()->greaterThanOrEqualTo($mulai) &&
                                        now()->lessThanOrEqualTo($akhir);
                                @endphp
                                <tr class="group hover:bg-g50/50 transition-colors">
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center bg-blue-50 text-primary border border-blue-200 py-1 px-2.5 rounded-lg text-[12px] font-extrabold tracking-wider uppercase">{{ $promo->kode_voucher }}</span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-heading font-extrabold text-g900 text-[14px] whitespace-nowrap">
                                            {{ $promo->tipe_diskon === 'persen' ? $promo->nilai_diskon . '%' : 'Rp ' . number_format($promo->nilai_diskon, 0, ',', '.') }}
                                        </div>
                                        <div class="text-[11px] font-medium text-g500">{{ $promo->tipe_diskon === 'persen' ? 'Potongan Persen' : 'Potongan Nominal' }}</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="text-[12px] font-semibold text-g700">{{ $mulai->format('d M Y, H:i') }}</div>
                                        <div class="text-[11px] font-medium text-g500">s/d {{ $akhir->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center bg-g50 text-g800 border border-g200 py-1 px-2.5 rounded text-[11px] font-extrabold">
                                            {{ $promo->kuota }} kuota
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center gap-1.5 {{ $aktif ? 'text-green-600 bg-green-50' : 'text-red-500 bg-red-50' }} py-1 px-2.5 rounded-lg text-[11px] font-extrabold tracking-widest uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $aktif ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                            {{ $aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                onclick="openEditPromoModal(this)"
                                                data-update-url="{{ route('admin.promos.update', $promo) }}"
                                                data-kode="{{ $promo->kode_voucher }}"
                                                data-tipe="{{ $promo->tipe_diskon }}"
                                                data-nilai="{{ $promo->nilai_diskon }}"
                                                data-kuota="{{ $promo->kuota }}"
                                                data-mulai="{{ $mulai->format('Y-m-d\TH:i') }}"
                                                data-berakhir="{{ $akhir->format('Y-m-d\TH:i') }}"
                                                class="inline-flex py-1.5 px-3 bg-blue-50 text-blue-600 border border-blue-100 rounded-lg font-bold text-[12px] hover:bg-blue-600 hover:text-white transition-colors items-center gap-1.5 cursor-pointer">
                                                <i class="fi fi-rr-edit"></i> Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" class="m-0" onsubmit="event.preventDefault(); window.confirmDelete(this, 'Promo {{ $promo->kode_voucher }} akan dihapus secara permanen.');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="inline-flex py-1.5 px-3 bg-red-50 text-red-600 border border-red-100 rounded-lg font-bold text-[12px] hover:bg-red-600 hover:text-white transition-colors items-center gap-1.5 cursor-pointer">
                                                    <i class="fi fi-rr-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-g500 font-semibold text-[13px]">
                                        Belum ada promo terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal id="editPromoModal" title="Edit Promo" maxWidth="max-w-xl" :show="$openEditPromo" closeFn="closeEditPromoModal">
        <form id="editPromoForm" method="POST" action="{{ $openEditPromo ? old('_edit_update_url', '#') : '#' }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_mode" value="edit">
            <input type="hidden" name="_edit_update_url" id="edit_promo_update_url" value="{{ $openEditPromo ? old('_edit_update_url') : '' }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="edit_kode_voucher" class="block text-[13px] font-semibold text-g700 mb-1.5">Kode Voucher</label>
                    <input id="edit_kode_voucher" name="kode_voucher" value="{{ $openEditPromo ? old('kode_voucher') : '' }}" required
                        class="w-full py-2.5 px-3.5 border border-g200 rounded-xl outline-none text-[14px] font-semibold text-g800 bg-white uppercase focus:border-primary focus:ring-3 focus:ring-primary/10">
                </div>
                <div>
                    <label for="edit_kuota" class="block text-[13px] font-semibold text-g700 mb-1.5">Kuota</label>
                    <input id="edit_kuota" type="number" name="kuota" min="0" value="{{ $openEditPromo ? old('kuota') : 0 }}" required
                        class="w-full py-2.5 px-3.5 border border-g200 rounded-xl outline-none text-[14px] font-medium text-g800 bg-white focus:border-primary focus:ring-3 focus:ring-primary/10">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="edit_tipe_diskon" class="block text-[13px] font-semibold text-g700 mb-1.5">Tipe Diskon</label>
                    <select id="edit_tipe_diskon" name="tipe_diskon" required
                        class="w-full py-2.5 px-3.5 border border-g200 rounded-xl outline-none text-[14px] font-medium text-g800 bg-white focus:border-primary focus:ring-3 focus:ring-primary/10 cursor-pointer">
                        <option value="persen" @selected($openEditPromo && old('tipe_diskon') === 'persen')>Persen (%)</option>
                        <option value="nominal" @selected($openEditPromo && old('tipe_diskon') === 'nominal')>Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label for="edit_nilai_diskon" class="block text-[13px] font-semibold text-g700 mb-1.5">Nilai Diskon</label>
                    <input id="edit_nilai_diskon" type="number" name="nilai_diskon" min="1" value="{{ $openEditPromo ? old('nilai_diskon') : '' }}" required
                        class="w-full py-2.5 px-3.5 border border-g200 rounded-xl outline-none text-[14px] font-medium text-g800 bg-white focus:border-primary focus:ring-3 focus:ring-primary/10">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="edit_tanggal_mulai" class="block text-[13px] font-semibold text-g700 mb-1.5">Tanggal Mulai</label>
                    <input id="edit_tanggal_mulai" type="datetime-local" name="tanggal_mulai" value="{{ $openEditPromo ? old('tanggal_mulai') : '' }}" required
                        class="w-full py-2.5 px-3.5 border border-g200 rounded-xl outline-none text-[13px] font-medium text-g800 bg-white focus:border-primary focus:ring-3 focus:ring-primary/10">
                </div>
                <div>
                    <label for="edit_tanggal_berakhir" class="block text-[13px] font-semibold text-g700 mb-1.5">Tanggal Berakhir</label>
                    <input id="edit_tanggal_berakhir" type="datetime-local" name="tanggal_berakhir" value="{{ $openEditPromo ? old('tanggal_berakhir') : '' }}" required
                        class="w-full py-2.5 px-3.5 border border-g200 rounded-xl outline-none text-[13px] font-medium text-g800 bg-white focus:border-primary focus:ring-3 focus:ring-primary/10">
                </div>
            </div>

            <div class="flex justify-end gap-2.5">
                <button type="button" onclick="closeEditPromoModal()" class="py-2.5 px-4 bg-white text-g700 border border-g200 rounded-xl font-semibold text-[13px] hover:bg-g50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex py-2.5 px-5 bg-primary text-white rounded-xl font-semibold text-[13px] hover:bg-primary-dark transition-colors items-center gap-2 cursor-pointer">
                    <i class="fi fi-rr-disk"></i> Simpan
                </button>
            </div>
        </form>
    </x-modal>

    @push('scripts')
    <script>
        function toggleAddPromoForm(forceState) {
            const card = document.getElementById('addPromoCard');
            const shouldShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('hidden');
            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function openEditPromoModal(btn) {
            const form = document.getElementById('editPromoForm');
            form.action = btn.dataset.updateUrl;
            document.getElementById('edit_promo_update_url').value = btn.dataset.updateUrl;
            document.getElementById('edit_kode_voucher').value = btn.dataset.kode || '';
            document.getElementById('edit_tipe_diskon').value = btn.dataset.tipe || 'persen';
            document.getElementById('edit_nilai_diskon').value = btn.dataset.nilai || 1;
            document.getElementById('edit_kuota').value = btn.dataset.kuota || 0;
            document.getElementById('edit_tanggal_mulai').value = btn.dataset.mulai || '';
            document.getElementById('edit_tanggal_berakhir').value = btn.dataset.berakhir || '';

            const modal = document.getElementById('editPromoModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditPromoModal() {
            const modal = document.getElementById('editPromoModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endpush
@endsection