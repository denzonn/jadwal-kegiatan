<div id="modalKegiatan"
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
        <button onclick="closeModal('#modalKegiatan')" class="absolute right-4 top-4 text-gray-500 text-xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <form method="POST" id="formKegiatan" action="{{ route('kegiatan.store') }}">
            @csrf

            <h2 class="text-lg font-semibold mb-4">Tambah Kegiatan</h2>
            <input type="hidden" name="_method" id="methodField" value="POST">

            <!-- Nama -->
            <div class="mb-3">
                <label class="text-sm">Nama Kegiatan</label>
                <input type="text" id="inputNama" name="nama_kegiatan" placeholder="Masukkan Nama Kegiatan"
                    class="w-full border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary rounded-lg px-4 py-2 outline-none transition">
            </div>

            <!-- Tanggal -->
            <div class="mb-3">
                <label class="text-sm">Tanggal</label>
                <input type="date" id="inputTanggal" name="tanggal_kegiatan"
                    class="w-full border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary rounded-lg px-4 py-2 outline-none transition">
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal('#modalKegiatan')" class="px-3 py-2 bg-gray-200 rounded-lg">
                    Batal
                </button>

                <button class="px-3 py-2 bg-primary text-white rounded-lg">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
