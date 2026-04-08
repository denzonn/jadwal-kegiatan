<div id="modalDetail"
    class="modal-backdrop hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex
           justify-center items-end md:items-center
           opacity-0 transition-opacity duration-200 z-50">

    <div
        class="bg-white absolute md:relative bottom-0 rounded-t-2xl md:rounded-xl
           w-full max-w-md mx-4 md:mx-4
           p-4 md:p-6
           transform translate-y-4 md:translate-y-0
           transition-all duration-200 ease-out">

        <!-- Close -->
        <button onclick="closeModal('#modalDetail')" class="absolute right-4 top-4 text-gray-500 text-xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- TITLE -->
        <h2 id="detailNama" class="text-lg font-semibold text-gray-800"></h2>

        <!-- STATUS -->
        <span id="detailStatus" class="inline-block mt-2 text-xs px-3 py-1 rounded-full"></span>

        <!-- SAMBUTAN -->
        <div id="wrapSambutan" class="mt-4 hidden">
            <div class="text-xs text-gray-500 mb-1">Sambutan</div>
            <div id="detailSambutan"
                class="bg-blue-50 text-blue-600 px-3 py-2 rounded-xl flex items-center gap-2 text-sm">
            </div>
        </div>

        <!-- PENGURUS -->
        <div class="mt-4">
            <div class="text-xs text-gray-500 mb-2">Pengurus</div>
            <div id="detailPengurus" class="flex flex-wrap gap-2"></div>
        </div>

    </div>
</div>
