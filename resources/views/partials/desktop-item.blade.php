@foreach ($items as $item)
    <div @if ($item->ikutKegiatan->count()) onclick="handleCardClick(event, this)"
                                data-nama="{{ $item->nama_kegiatan }}"
                                data-status="{{ $item->status }}"
                                data-sambutan="{{ $item->sambutan->nama ?? '' }}"
                                data-pengurus='@json($item->ikutKegiatan->map(fn($i) => $i->pengurus->nama))' @endif
        class="group flex items-start justify-between px-6 py-5
                            {{ $item->ikutKegiatan->count() ? 'hover:bg-gray-50 cursor-pointer' : '' }}">

        <!-- LEFT -->
        <div class="flex-1">

            <!-- TITLE -->
            <h3 class="font-semibold text-gray-800 group-hover:text-primary">
                {{ $item->nama_kegiatan }}
            </h3>

            <!-- SAMBUTAN -->
            @if ($item->sambutan)
                <div class="mt-1 text-xs text-blue-600 flex gap-1 items-center">
                    <i class="fa-solid fa-microphone"></i>
                    {{ $item->sambutan->nama }}
                </div>
            @endif

            <!-- ✅ PENGURUS (INI YANG KAMU KURANG) -->
            @if ($item->ikutKegiatan->count())
                <div class="mt-3 flex flex-wrap gap-2">

                    @foreach ($item->ikutKegiatan->take(5) as $ikut)
                        <div class="flex items-center gap-2 bg-gray-100 px-2 py-1 rounded-full text-xs">

                            <!-- avatar -->
                            <div
                                class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-[10px] font-semibold">
                                {{ strtoupper(substr($ikut->pengurus->nama, 0, 1)) }}
                            </div>

                            <span>{{ $ikut->pengurus->nama }}</span>
                        </div>
                    @endforeach

                    @if ($item->ikutKegiatan->count() > 5)
                        <span class="text-xs text-gray-400">
                            +{{ $item->ikutKegiatan->count() - 5 }}
                        </span>
                    @endif

                </div>
            @endif

        </div>

        <!-- RIGHT -->
        <div class="flex items-center gap-3 ml-4">

            <!-- STATUS -->
            <span
                class="text-xs px-3 py-1 rounded-full
                            {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                {{ $item->status }}
            </span>

            <!-- ACTION -->
            <div class="mt-3 flex justify-end gap-2">
                @php
                    $isToday = \Carbon\Carbon::parse($item->tanggal_kegiatan)->timezone('Asia/Jakarta')->isToday();
                @endphp

                <!-- ✅ INPUT / EDIT PENGURUS -->
                @if (($item->status != 'Selesai' && $item->ikutKegiatan->count() == 0) || ($item->status == 'Selesai' && $isToday))
                    <button onclick="event.stopPropagation(); openInputPengurus(this)" data-id="{{ $item->id }}"
                        data-pengurus='@json($item->ikutKegiatan->pluck('pengurus_id'))' data-sambutan="{{ $item->is_sambutan }}"
                        class="w-8 h-8 rounded-full
                                                {{ $item->ikutKegiatan->count() ? 'bg-emerald-500' : 'bg-primary' }}
                                                text-white flex items-center justify-center shadow">

                        <i
                            class="fa-solid
                                                {{ $item->ikutKegiatan->count() ? 'fa-user-plus' : 'fa-user-plus' }}
                                                text-xs"></i>
                    </button>
                @endif


                <!-- ✅ EDIT KEGIATAN (HANYA SEBELUM SELESAI) -->
                @if ($item->status != 'Selesai')
                    <button onclick="event.stopPropagation(); openEditKegiatan(this)" data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama_kegiatan }}" data-tanggal="{{ $item->tanggal_kegiatan }}"
                        class="w-8 h-8 rounded-full bg-yellow-500 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </button>
                @endif


                <!-- ✅ DELETE (HANYA SEBELUM SELESAI) -->
                @if ($item->status != 'Selesai')
                    <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="button"
                            class="btn-delete w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </form>
                @endif
            </div>

        </div>

    </div>
@endforeach
