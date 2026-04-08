<div id="modalInputPengurus"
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
        <button onclick="closeModal('#modalInputPengurus')" class="absolute right-4 top-4 text-gray-500 text-xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <form method="POST" id="formSelesai">
            @csrf

            <input type="hidden" name="kegiatan_id" id="kegiatan_id">

            <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <span class="text-green-600">✔</span>
                Selesaikan Kegiatan
            </h2>

            <!-- PILIH PENGURUS -->
            <div class="mb-5">
                <label class="text-sm font-semibold text-gray-700">Pilih Pengurus</label>

                <div class="grid grid-cols-2 gap-3 mt-3 max-h-48 overflow-y-auto pr-1">

                    @foreach ($pengurus as $p)
                        <label class="cursor-pointer group">
                            <input type="checkbox" name="pengurus[]" value="{{ $p->id }}" class="hidden peer">

                            <div
                                class="flex items-center justify-between px-3 py-2 rounded-xl border border-gray-200
                           bg-white
                           transition-all duration-200
                           peer-checked:bg-primary/10
                           peer-checked:border-primary
                           hover:border-primary hover:shadow-sm">

                                <span class="text-sm text-gray-700 group-hover:text-primary">
                                    {{ $p->nama }}
                                </span>

                                <!-- CHECK ICON -->
                                <div
                                    class="w-5 h-5 flex items-center justify-center rounded-full border border-gray-300
                               text-white text-xs
                               peer-checked:bg-primary peer-checked:border-primary">
                                    ✓
                                </div>
                            </div>
                        </label>
                    @endforeach

                </div>
            </div>

            <!-- SAMBUTAN -->
            <div class="mb-5">
                <label class="text-sm font-semibold text-gray-700">
                    Sambutan <span class="text-gray-400">(Opsional)</span>
                </label>

                <div class="relative mt-2">
                    <select name="sambutan_id"
                        class="w-full border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary
                   rounded-xl px-4 py-2.5 outline-none transition appearance-none bg-white">

                        <option value="">Tidak ada</option>

                        @foreach ($pengurus as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach

                    </select>

                    <!-- ICON DROPDOWN -->
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        ▼
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal('#modalInputPengurus')"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition">
                    Batal
                </button>

                <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl shadow-sm transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
