@extends('layouts.app')

@section('title', 'Kelola Kategori - Admin Elektronik Modern')

@section('head')
@endsection

@section('header')
@endsection

@section('content')
    <div class="flex flex-col md:flex-row min-h-screen bg-g50">
        @include('partials.admin-sidebar')

        @php
            $openCreateCategory = old('_form_mode') === 'create' && $errors->any();
            $openEditCategory = old('_form_mode') === 'edit' && $errors->any();
        @endphp
        <div class="flex-1 w-full min-w-0 flex flex-col p-6 md:p-8 overflow-y-auto h-screen relative">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8 pt-12 md:pt-0">
                <h1 class="font-heading text-[24px] font-extrabold text-g900">Kelola Kategori</h1>
                <button type="button" onclick="toggleAddCategoryForm()"
                    class="inline-flex py-2.5 px-5 bg-primary text-white rounded-xl font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center gap-2 cursor-pointer">
                    <i class="fi fi-rr-plus"></i> Tambah Kategori
                </button>
            </div>

            <div id="addCategoryCard" class="{{ $openCreateCategory ? '' : 'hidden ' }}bg-white rounded-2xl shadow-sm border border-g100 mb-8">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-layer-plus text-primary"></i> Tambah Kategori
                    </h3>
                    <button type="button" onclick="toggleAddCategoryForm(false)" class="text-xs font-bold text-g500 hover:text-g800 px-3 py-1.5 rounded-lg border border-g200 hover:bg-g50 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">
                    <div class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-4 items-end">
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Nama Kategori</label>
                            <input name="nama_kategori" value="{{ $openCreateCategory ? old('nama_kategori') : '' }}" required
                                class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Ikon Kategori</label>
                            <input type="file" name="ikon_kategori" accept="image/*,.svg" required
                                class="w-full py-2 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[12px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        </div>
                        <button type="submit" class="inline-flex py-2.5 px-5 bg-primary text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center justify-center gap-2 h-[42px]">
                            <i class="fi fi-rr-disk"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-g100">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-tags text-primary"></i> Daftar Kategori
                    </h3>
                    <span class="inline-flex items-center bg-blue-50 text-blue-600 border border-blue-200 py-1 px-2.5 rounded text-[11px] font-extrabold tracking-widest uppercase">{{ $kategoris->count() }} kategori</span>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[800px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Kategori</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Ikon</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Jumlah Produk</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategoris as $kategori)
                                @php
                                    $iconExists = $kategori->ikon_kategori && \Illuminate\Support\Facades\Storage::disk('public')->exists('categories/' . $kategori->ikon_kategori);
                                @endphp
                                <tr class="group hover:bg-g50/50 transition-colors">
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="flex items-center gap-3">
                                            @if ($iconExists)
                                                <div class="w-10 h-10 rounded-lg bg-white border border-g100 p-1 flex items-center justify-center shrink-0">
                                                    <img src="{{ asset('storage/categories/' . $kategori->ikon_kategori) }}"
                                                        alt="{{ $kategori->nama_kategori }}"
                                                        class="w-full h-full object-contain mix-blend-multiply"
                                                        loading="lazy" decoding="async">
                                                </div>
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-g50 border border-g100 flex items-center justify-center shrink-0 text-primary text-xl">
                                                    <i class="fi {{ $kategori->fallback_icon }}"></i>
                                                </div>
                                            @endif
                                            <div class="font-bold text-g800 text-[13px]">{{ $kategori->nama_kategori }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center bg-blue-50 text-blue-600 border border-blue-200 py-1 px-2 rounded text-[10px] font-bold tracking-wider max-w-[160px] truncate">{{ $kategori->ikon_kategori ?? 'Tidak ada ikon' }}</span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="text-[13px] font-semibold text-g600"><strong class="text-g900 font-extrabold">{{ $kategori->produks_count }}</strong> produk</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                onclick="openEditCategoryModal(this)"
                                                data-update-url="{{ route('admin.categories.update', $kategori) }}"
                                                data-nama="{{ $kategori->nama_kategori }}"
                                                data-ikon="{{ $iconExists ? asset('storage/categories/' . $kategori->ikon_kategori) : '' }}"
                                                class="inline-flex py-1.5 px-3 bg-blue-50 text-blue-600 border border-blue-100 rounded-lg font-bold text-[12px] hover:bg-blue-600 hover:text-white transition-colors items-center gap-1.5 cursor-pointer">
                                                <i class="fi fi-rr-edit"></i> Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $kategori) }}" onsubmit="event.preventDefault(); window.confirmDelete(this, 'Kategori {{ $kategori->nama_kategori }} akan dihapus secara permanen.');" class="m-0">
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
                                    <td colspan="4" class="py-8 px-6 text-center text-g500 font-semibold text-[13px]">
                                        Belum ada kategori terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kategori langsung di halaman -->
    <div id="editCategoryModal" onclick="if (event.target === this) closeEditCategoryModal()" class="{{ $openEditCategory ? 'flex' : 'hidden' }} fixed inset-0 z-[1050] bg-dark/60 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-card-lg border border-g100 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-g100 flex justify-between items-center">
                <div>
                    <h3 class="font-heading text-[18px] font-extrabold text-g900">Edit Kategori</h3>
                    <p class="text-[13px] text-g500 mt-0.5">Perbarui nama atau ikon kategori di bawah ini.</p>
                </div>
                <button type="button" onclick="closeEditCategoryModal()" class="w-9 h-9 rounded-xl bg-g50 text-g500 hover:bg-g100 hover:text-g800 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fi fi-rr-cross-small text-lg"></i>
                </button>
            </div>
            <form id="editCategoryForm" method="POST" action="{{ $openEditCategory ? old('_edit_update_url', '#') : '#' }}" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_update_url" id="edit_category_update_url" value="{{ $openEditCategory ? old('_edit_update_url') : '' }}">

                <div class="space-y-4 mb-6">
                    <div>
                        <x-label for="edit_nama_kategori">Nama Kategori</x-label>
                        <x-input id="edit_nama_kategori" name="nama_kategori" value="{{ $openEditCategory ? old('nama_kategori') : '' }}" required />
                    </div>
                    <div>
                        <x-label for="edit_ikon_kategori">Ikon Baru (Opsional)</x-label>
                        <input id="edit_ikon_kategori" type="file" name="ikon_kategori" accept="image/*,.svg"
                            class="w-full py-2.5 px-3.5 border-[1.5px] border-g200 rounded-xl outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-bold file:bg-primary-light file:text-primary hover:file:bg-primary/20">
                    </div>
                    <div id="editCategoryIconPreviewWrap" class="hidden flex items-center gap-3 p-3 rounded-xl bg-g50 border border-g200">
                        <img id="editCategoryIconPreview" src="" alt="Preview Ikon" class="w-10 h-10 rounded-lg object-contain bg-white border border-g100 p-1">
                        <span class="text-xs font-semibold text-g600">Ikon saat ini (kosongkan upload jika tidak ingin mengganti)</span>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2 border-t border-g100">
                    <x-button type="button" variant="outline" onclick="closeEditCategoryModal()" class="py-2.5 px-5 text-[14px] cursor-pointer">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" class="py-2.5 px-5 text-[14px] cursor-pointer">
                        <i class="fi fi-rr-disk"></i> Simpan Perubahan
                    </x-button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleAddCategoryForm(forceState) {
            const card = document.getElementById('addCategoryCard');
            const shouldShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('hidden');
            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function openEditCategoryModal(btn) {
            const form = document.getElementById('editCategoryForm');
            form.action = btn.dataset.updateUrl;
            document.getElementById('edit_category_update_url').value = btn.dataset.updateUrl;
            document.getElementById('edit_nama_kategori').value = btn.dataset.nama || '';

            const imgWrap = document.getElementById('editCategoryIconPreviewWrap');
            const imgEl = document.getElementById('editCategoryIconPreview');
            if (btn.dataset.ikon) {
                imgEl.src = btn.dataset.ikon;
                imgWrap.classList.remove('hidden');
            } else {
                imgWrap.classList.add('hidden');
            }

            const modal = document.getElementById('editCategoryModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditCategoryModal() {
            const modal = document.getElementById('editCategoryModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endpush
@endsection
