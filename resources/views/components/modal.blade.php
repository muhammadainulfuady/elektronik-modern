@props(['id', 'title', 'maxWidth' => 'max-w-lg', 'show' => false, 'closeFn'])

<div id="{{ $id }}"
    onclick="if (event.target === this) {{ $closeFn }}()"
    class="{{ $show ? 'flex' : 'hidden' }} fixed inset-0 z-[1050] bg-g900/45 items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-card-lg border border-g100 w-full {{ $maxWidth }} max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-g100 flex items-center justify-between sticky top-0 bg-white z-10">
            <h3 class="font-heading text-[17px] font-bold text-g900">{{ $title }}</h3>
            <button type="button" onclick="{{ $closeFn }}()" class="text-g400 hover:text-g700 p-1 transition-colors cursor-pointer" aria-label="Tutup">
                <i class="fi fi-rr-cross-small text-xl leading-none"></i>
            </button>
        </div>
        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
