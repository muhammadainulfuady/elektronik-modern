@extends('layouts.app')

@section('title', 'Kelola Produk – Admin Elektronik Modern')

@section('head')
@endsection

@section('header')
@endsection

@section('content')
    <div class="flex flex-col md:flex-row min-h-screen bg-g50">
        @include('partials.admin-sidebar')

        @php
            $openCreateProduct = old('_form_mode') === 'create' && $errors->any();
            $openEditProduct = old('_form_mode') === 'edit' && $errors->any();
        @endphp
        <div class="flex-1 w-full min-w-0 flex flex-col p-6 md:p-8 overflow-y-auto h-screen relative">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8 pt-12 md:pt-0">
                <h1 class="font-heading text-[24px] font-extrabold text-g900">Kelola Produk</h1>
                <button type="button" onclick="toggleAddProductForm()"
                    class="inline-flex py-2.5 px-5 bg-primary text-white rounded-xl font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center gap-2 cursor-pointer">
                    <i class="fi fi-rr-plus"></i> Tambah Produk
                </button>
            </div>

            <div id="addProductCard" class="{{ $openCreateProduct ? '' : 'hidden ' }}bg-white rounded-2xl shadow-sm border border-g100 mb-8">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-layer-plus text-primary"></i> Tambah Produk
                    </h3>
                    <button type="button" onclick="toggleAddProductForm(false)" class="text-xs font-bold text-g500 hover:text-g800 px-3 py-1.5 rounded-lg border border-g200 hover:bg-g50 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Nama Produk</label>
                            <input name="nama_produk" value="{{ old('nama_produk') }}" required
                                class="w-full py-2.5 px-3 border-[1.5px] {{ $errors->has('nama_produk') ? 'border-red-500' : 'border-g200' }} rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                            @error('nama_produk')
                                <div class="mt-1 text-[11px] font-bold text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Kategori</label>
                            <select name="id_kategori" required
                                class="w-full py-2.5 px-3 border-[1.5px] {{ $errors->has('id_kategori') ? 'border-red-500' : 'border-g200' }} rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 cursor-pointer">
                                <option value="">Pilih kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id_kategori }}" @selected(old('id_kategori') == $kategori->id_kategori)>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kategori')
                                <div class="mt-1 text-[11px] font-bold text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Harga</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-[13px] font-bold text-g500">Rp</div>
                                <input type="number" name="harga" min="0" value="{{ old('harga') }}" required
                                    class="w-full py-2.5 pl-9 pr-3 border-[1.5px] {{ $errors->has('harga') ? 'border-red-500' : 'border-g200' }} rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                            </div>
                            @error('harga')
                                <div class="mt-1 text-[11px] font-bold text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Stok</label>
                            <input type="number" name="stok" min="0" value="{{ old('stok') }}" required
                                class="w-full py-2.5 px-3 border-[1.5px] {{ $errors->has('stok') ? 'border-red-500' : 'border-g200' }} rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                            @error('stok')
                                <div class="mt-1 text-[11px] font-bold text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Gambar Produk</label>
                            <input type="file" name="gambar" accept="image/*" required
                                class="w-full py-2 px-3 border-[1.5px] {{ $errors->has('gambar') ? 'border-red-500' : 'border-g200' }} rounded-lg outline-none text-[12px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                            @error('gambar')
                                <div class="mt-1 text-[11px] font-bold text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" required
                            class="w-full py-2.5 px-3 border-[1.5px] {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-g200' }} rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="mt-1 text-[11px] font-bold text-red-500">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div>
                        <button type="submit" class="inline-flex py-2.5 px-5 bg-primary text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center gap-2">
                            <i class="fi fi-rr-disk"></i> Simpan Produk
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-g100">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-box text-primary"></i> Daftar Produk
                    </h3>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[800px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">ID</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Produk</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Kategori</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Harga</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Stok</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Status</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produks as $produk)
                                <tr class="group hover:bg-g50/50 transition-colors">
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-bold text-g400 text-[12px]">#P{{ str_pad((string) $produk->id_produk, 3, '0', STR_PAD_LEFT) }}</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="flex items-center gap-3">
                                            <div class="w-11 h-11 rounded-lg bg-white border border-g100 p-1 flex items-center justify-center shrink-0">
                                                @if($produk->gambar)
                                                    <img src="{{ asset('storage/products/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" loading="lazy" decoding="async" class="w-full h-full object-contain mix-blend-multiply">
                                                @else
                                                    <i class="fi fi-rr-picture text-g300"></i>
                                                @endif
                                            </div>
                                            <div class="font-bold text-g800 text-[13px] line-clamp-2 max-w-[200px]">{{ $produk->nama_produk }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center bg-blue-50 text-blue-600 border border-blue-200 py-1 px-2.5 rounded text-[10px] font-extrabold tracking-widest uppercase">
                                            {{ $produk->kategori->nama_kategori ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-heading font-extrabold text-g900 text-[14px] whitespace-nowrap">
                                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        @php
                                            $stokClass = $produk->stok > 10 ? 'bg-green-50 text-green-600 border-green-200' : ($produk->stok > 0 ? 'bg-orange-50 text-orange-600 border-orange-200' : 'bg-red-50 text-red-600 border-red-200');
                                        @endphp
                                        <span class="inline-flex items-center {{ $stokClass }} border py-1 px-2.5 rounded text-[11px] font-extrabold tracking-widest">
                                            {{ $produk->stok }} unit
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center gap-1.5 {{ $produk->stok > 0 ? 'text-green-600' : 'text-red-500' }} text-[12px] font-bold">
                                            <span class="w-2 h-2 rounded-full {{ $produk->stok > 0 ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                            {{ $produk->stok > 0 ? 'Aktif' : 'Habis' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                onclick="openEditProductModal(this)"
                                                data-update-url="{{ route('admin.products.update', $produk) }}"
                                                data-nama="{{ $produk->nama_produk }}"
                                                data-kategori="{{ $produk->id_kategori }}"
                                                data-harga="{{ $produk->harga }}"
                                                data-stok="{{ $produk->stok }}"
                                                data-deskripsi="{{ $produk->deskripsi }}"
                                                data-gambar="{{ $produk->gambar ? asset('storage/products/' . $produk->gambar) : '' }}"
                                                class="inline-flex py-1.5 px-3 bg-blue-50 text-blue-600 border border-blue-100 rounded-lg font-bold text-[12px] hover:bg-blue-600 hover:text-white transition-colors items-center gap-1.5 cursor-pointer" title="Edit">
                                                <i class="fi fi-rr-edit"></i> Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.products.destroy', $produk) }}" onsubmit="event.preventDefault(); window.confirmDelete(this, 'Produk {{ $produk->nama_produk }} akan dihapus secara permanen.');" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors" title="Hapus">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 px-6 text-center text-g500 font-semibold text-[13px]">
                                        Belum ada produk terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($produks->hasPages())
                <div class="p-6 border-t border-g100 flex justify-center w-full overflow-hidden">
                    <div class="inline-flex max-w-full bg-white rounded-xl shadow-sm border border-g200 p-1">
                        {{ $produks->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Edit Produk langsung di halaman -->
    <div id="editProductModal" onclick="if (event.target === this) closeEditProductModal()" class="{{ $openEditProduct ? 'flex' : 'hidden' }} fixed inset-0 z-[1050] bg-dark/60 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-card-lg border border-g100 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-5 border-b border-g100 flex justify-between items-center sticky top-0 bg-white z-10">
                <div>
                    <h3 class="font-heading text-[18px] font-extrabold text-g900">Edit Produk</h3>
                    <p class="text-[13px] text-g500 mt-0.5">Perbarui detail produk di bawah ini.</p>
                </div>
                <button type="button" onclick="closeEditProductModal()" class="w-9 h-9 rounded-xl bg-g50 text-g500 hover:bg-g100 hover:text-g800 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fi fi-rr-cross-small text-lg"></i>
                </button>
            </div>
            <form id="editProductForm" method="POST" action="{{ $openEditProduct ? old('_edit_update_url', '#') : '#' }}" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_update_url" id="edit_update_url" value="{{ $openEditProduct ? old('_edit_update_url') : '' }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Nama Produk</label>
                        <input id="edit_nama_produk" name="nama_produk" value="{{ $openEditProduct ? old('nama_produk') : '' }}" required
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Kategori</label>
                        <select id="edit_id_kategori" name="id_kategori" required
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 cursor-pointer">
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id_kategori }}" @selected($openEditProduct && old('id_kategori') == $kategori->id_kategori)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Harga</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-[13px] font-bold text-g500">Rp</div>
                            <input id="edit_harga" type="number" name="harga" min="0" value="{{ $openEditProduct ? old('harga') : '' }}" required
                                class="w-full py-2.5 pl-9 pr-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Stok</label>
                        <input id="edit_stok" type="number" name="stok" min="0" value="{{ $openEditProduct ? old('stok') : '' }}" required
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Gambar Baru (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full py-2 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[12px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[11px] file:font-bold file:bg-primary/10 file:text-primary">
                    </div>
                </div>

                <div id="editProductImgPreviewWrap" class="hidden mb-4 flex items-center gap-3 p-3 rounded-xl bg-g50 border border-g200">
                    <img id="editProductImgPreview" src="" alt="Preview Produk" class="w-12 h-12 rounded-lg object-contain bg-white border border-g100 p-1">
                    <span class="text-xs font-semibold text-g600">Gambar produk saat ini (kosongkan upload jika tidak ingin mengganti)</span>
                </div>

                <div class="mb-6">
                    <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" required
                        class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">{{ $openEditProduct ? old('deskripsi') : '' }}</textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeEditProductModal()" class="py-2.5 px-5 bg-white text-g700 border-[1.5px] border-g200 rounded-lg font-bold text-[13px] hover:border-primary hover:text-primary transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex py-2.5 px-5 bg-primary text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-primary-dark transition-all items-center gap-2 cursor-pointer">
                        <i class="fi fi-rr-disk"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleAddProductForm(forceState) {
            const card = document.getElementById('addProductCard');
            const shouldShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('hidden');
            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function openEditProductModal(btn) {
            const form = document.getElementById('editProductForm');
            form.action = btn.dataset.updateUrl;
            document.getElementById('edit_update_url').value = btn.dataset.updateUrl;
            document.getElementById('edit_nama_produk').value = btn.dataset.nama || '';
            document.getElementById('edit_id_kategori').value = btn.dataset.kategori || '';
            document.getElementById('edit_harga').value = btn.dataset.harga || 0;
            document.getElementById('edit_stok').value = btn.dataset.stok || 0;
            document.getElementById('edit_deskripsi').value = btn.dataset.deskripsi || '';

            const imgWrap = document.getElementById('editProductImgPreviewWrap');
            const imgEl = document.getElementById('editProductImgPreview');
            if (btn.dataset.gambar) {
                imgEl.src = btn.dataset.gambar;
                imgWrap.classList.remove('hidden');
            } else {
                imgWrap.classList.add('hidden');
            }

            const modal = document.getElementById('editProductModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditProductModal() {
            const modal = document.getElementById('editProductModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endpush
@endsection

@section('footer')
@endsection
