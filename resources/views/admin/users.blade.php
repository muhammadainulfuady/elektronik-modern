@extends('layouts.app')

@section('title', 'Kelola Customer – Admin Elektronik Modern')

@section('head')
@endsection

@section('header')
@endsection

@section('content')
    <div class="flex flex-col md:flex-row min-h-screen bg-g50">
        @include('partials.admin-sidebar')

        @php
            $openCreateUser = old('_form_mode') === 'create' && $errors->any();
            $openEditUser = old('_form_mode') === 'edit' && $errors->any();
        @endphp
        <div class="flex-1 w-full min-w-0 flex flex-col p-6 md:p-8 overflow-y-auto h-screen relative">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8 pt-12 md:pt-0">
                <h1 class="font-heading text-[24px] font-extrabold text-g900">Kelola Customer</h1>
                <button type="button" onclick="toggleAddUserForm()"
                    class="inline-flex py-2.5 px-5 bg-primary text-white rounded-xl font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center gap-2 cursor-pointer">
                    <i class="fi fi-rr-plus"></i> Tambah Customer
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-green-50 text-green-600"><i class="fi fi-rr-users"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Total Customer</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $users->total() }}</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-blue-50 text-blue-600"><i class="fi fi-rr-shopping-cart"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Punya Pesanan</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $users->getCollection()->where('pesanans_count', '>', 0)->count() }}</div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-g100 flex items-center gap-4 hover:shadow-card transition-shadow">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 bg-teal-50 text-teal-600"><i class="fi fi-rr-box"></i></div>
                    <div>
                        <div class="text-[12px] font-bold text-g500 uppercase tracking-wider mb-1">Total Pesanan</div>
                        <div class="font-heading text-2xl font-extrabold text-g900">{{ $users->getCollection()->sum('pesanans_count') }}</div>
                    </div>
                </div>
            </div>

            <div id="addUserCard" class="{{ $openCreateUser ? '' : 'hidden ' }}bg-white rounded-2xl shadow-sm border border-g100 mb-8">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-user-add text-primary"></i> Tambah Customer
                    </h3>
                    <button type="button" onclick="toggleAddUserForm(false)" class="text-xs font-bold text-g500 hover:text-g800 px-3 py-1.5 rounded-lg border border-g200 hover:bg-g50 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}" class="p-6">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">
                    <div class="grid grid-cols-1 md:grid-cols-[1fr_1fr_1fr_auto] gap-4 items-end">
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Nama</label>
                            <input name="nama" value="{{ $openCreateUser ? old('nama') : '' }}" required class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ $openCreateUser ? old('email') : '' }}" required class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Password</label>
                            <input type="password" name="password" required class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 transition-all focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        </div>
                        <div>
                            <button type="submit" class="inline-flex py-2.5 px-5 bg-primary text-white rounded-lg font-bold text-[13px] shadow-sm hover:bg-primary-dark hover:-translate-y-px transition-all items-center justify-center gap-2 h-[42px] w-full md:w-auto">
                                <i class="fi fi-rr-plus"></i> Tambah
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-g100">
                <div class="p-6 border-b border-g100 flex justify-between items-center">
                    <h3 class="font-heading text-[16px] font-extrabold text-g900 flex items-center gap-2">
                        <i class="fi fi-rr-users text-primary"></i> Daftar Customer
                    </h3>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[800px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">ID</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Nama</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Email</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Role</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200">Jumlah Pesanan</th>
                                <th class="bg-g50 py-3.5 px-6 text-xs font-extrabold text-g500 uppercase tracking-widest border-b border-g200 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="group hover:bg-g50/50 transition-colors">
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="font-bold text-g400 text-[12px]">#{{ $user->id_users }}</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center font-extrabold text-[12px] text-blue-600 border border-blue-100">
                                                {{ strtoupper(substr($user->nama, 0, 2)) }}
                                            </div>
                                            <span class="font-bold text-g800 text-[13px]">{{ $user->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <div class="text-[13px] font-medium text-g500">{{ $user->email }}</div>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center gap-1 bg-green-50 text-green-600 border border-green-200 py-1 px-2 rounded text-[11px] font-extrabold tracking-widest uppercase">
                                            <i class="fi fi-rr-user text-[10px]"></i> {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none">
                                        <span class="inline-flex items-center bg-blue-50 text-blue-600 border border-blue-200 py-1 px-2 rounded text-[11px] font-extrabold tracking-widest uppercase">
                                            {{ $user->pesanans_count }} pesanan
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 border-b border-g100 group-last:border-none text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                onclick="openEditUserModal(this)"
                                                data-update-url="{{ route('admin.users.update', $user) }}"
                                                data-nama="{{ $user->nama }}"
                                                data-email="{{ $user->email }}"
                                                class="inline-flex py-1.5 px-3 bg-blue-50 text-blue-600 border border-blue-100 rounded-lg font-bold text-[12px] hover:bg-blue-600 hover:text-white transition-colors items-center gap-1.5 cursor-pointer">
                                                <i class="fi fi-rr-edit"></i> Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="event.preventDefault(); window.confirmDelete(this, 'Customer {{ $user->nama }} akan dihapus secara permanen beserta seluruh riwayat pesanannya.');" class="m-0">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="inline-flex py-1.5 px-3 bg-red-50 text-red-600 border border-red-100 rounded-lg font-bold text-[12px] hover:bg-red-600 hover:text-white transition-colors items-center gap-1.5">
                                                    <i class="fi fi-rr-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-g500 font-semibold text-[13px]">
                                        Belum ada customer terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                <div class="p-6 border-t border-g100 flex justify-center w-full overflow-hidden">
                    <div class="inline-flex max-w-full bg-white rounded-xl shadow-sm border border-g200 p-1">
                        {{ $users->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Edit Customer langsung di halaman -->
    <div id="editUserModal" onclick="if (event.target === this) closeEditUserModal()" class="{{ $openEditUser ? 'flex' : 'hidden' }} fixed inset-0 z-[1050] bg-dark/60 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-card-lg border border-g100 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-5 border-b border-g100 flex justify-between items-center">
                <div>
                    <h3 class="font-heading text-[18px] font-extrabold text-g900">Edit Customer</h3>
                    <p class="text-[13px] text-g500 mt-0.5">Perbarui informasi akun customer di bawah ini.</p>
                </div>
                <button type="button" onclick="closeEditUserModal()" class="w-9 h-9 rounded-xl bg-g50 text-g500 hover:bg-g100 hover:text-g800 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fi fi-rr-cross-small text-lg"></i>
                </button>
            </div>
            <form id="editUserForm" method="POST" action="{{ $openEditUser ? old('_edit_update_url', '#') : '#' }}" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" name="_edit_update_url" id="edit_user_update_url" value="{{ $openEditUser ? old('_edit_update_url') : '' }}">

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Nama</label>
                        <input id="edit_user_nama" name="nama" value="{{ $openEditUser ? old('nama') : '' }}" required
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Email</label>
                        <input id="edit_user_email" type="email" name="email" value="{{ $openEditUser ? old('email') : '' }}" required
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-g700 tracking-widest uppercase mb-1.5">Password Baru (Opsional)</label>
                        <input id="edit_user_password" type="password" name="password"
                            class="w-full py-2.5 px-3 border-[1.5px] border-g200 rounded-lg outline-none text-[13px] font-semibold text-g800 bg-g50 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">
                        <div class="text-[11px] text-g500 mt-1.5 font-medium flex items-center gap-1"><i class="fi fi-rr-info text-primary"></i> Kosongkan jika tidak ingin mengubah password.</div>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeEditUserModal()" class="py-2.5 px-5 bg-white text-g700 border-[1.5px] border-g200 rounded-lg font-bold text-[13px] hover:border-primary hover:text-primary transition-all cursor-pointer">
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
        function toggleAddUserForm(forceState) {
            const card = document.getElementById('addUserCard');
            const shouldShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('hidden');
            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function openEditUserModal(btn) {
            const form = document.getElementById('editUserForm');
            form.action = btn.dataset.updateUrl;
            document.getElementById('edit_user_update_url').value = btn.dataset.updateUrl;
            document.getElementById('edit_user_nama').value = btn.dataset.nama || '';
            document.getElementById('edit_user_email').value = btn.dataset.email || '';
            document.getElementById('edit_user_password').value = '';

            const modal = document.getElementById('editUserModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditUserModal() {
            const modal = document.getElementById('editUserModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endpush
@endsection

@section('footer')
@endsection