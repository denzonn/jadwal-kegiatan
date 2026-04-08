@forelse ($kegiatan as $tanggal => $items)
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

        <div class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-primary to-primary/80">
            <div>
                <h2 class="font-semibold text-white text-lg">
                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                </h2>
                <p class="text-xs text-white/80 mt-1">Jadwal kegiatan</p>
            </div>

            <span class="text-xs bg-white/20 text-white px-3 py-1 rounded-full backdrop-blur">
                {{ count($items) }} kegiatan
            </span>
        </div>

        <div class="divide-y">
            @include('partials.home-desktop-item', ['items' => $items])
        </div>

    </div>
@empty
    <!-- EMPTY -->
    <div class="flex flex-col items-center justify-center text-center mt-24">
        <div class="text-7xl mb-4">📭</div>
        <h2 class="text-gray-700 font-semibold text-2xl">
            Belum ada kegiatan
        </h2>
        <p class="text-gray-500 mt-2">
            Klik tombol <b>Tambah</b> untuk mulai
        </p>
    </div>
@endforelse
