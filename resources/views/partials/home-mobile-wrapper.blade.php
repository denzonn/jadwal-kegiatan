@forelse ($kegiatan as $tanggal => $items)
    <div class="space-y-3">

        <div class="text-xs font-semibold text-primary bg-primary/10 px-3 py-1 rounded-full inline-block">
            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
        </div>

        @include('partials.home-mobile-item', ['items' => $items])

    </div>
@empty
    <!-- EMPTY STATE -->
    <div class="flex flex-col items-center justify-center text-center mt-20">
        <div class="text-5xl mb-3">📅</div>
        <h2 class="text-gray-700 font-semibold text-lg">
            Belum ada kegiatan
        </h2>
        <p class="text-gray-500  mt-1">
            Silakan tambahkan kegiatan terlebih dahulu
        </p>
    </div>
@endforelse
