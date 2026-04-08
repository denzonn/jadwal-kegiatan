@foreach ($items as $item)
    <div @if ($item->ikutKegiatan->count()) onclick="handleCardClick(event, this)"
                            data-nama="{{ $item->nama_kegiatan }}"
                            data-status="{{ $item->status }}"
                            data-sambutan="{{ $item->sambutan->nama ?? '' }}"
                            data-pengurus='@json($item->ikutKegiatan->map(fn($i) => $i->pengurus->nama))' @endif
        class="bg-white p-4 rounded-2xl shadow-md border border-gray-100 relative overflow-hidden
                        {{ $item->ikutKegiatan->count() ? 'cursor-pointer hover:shadow-lg transition' : '' }}">

        <!-- indicator -->
        <div
            class="absolute left-0 top-0 bottom-0 w-1
                        {{ $item->status == 'Selesai' ? 'bg-green-500' : 'bg-yellow-400' }}">
        </div>

        <div class="pl-2">

            <!-- HEADER -->
            <div class="flex justify-between">
                <h3 class="font-semibold text-sm text-gray-800">
                    {{ $item->nama_kegiatan }}
                </h3>

                <span
                    class="text-[10px] px-2 py-1 rounded-full
                                {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                    {{ $item->status }}
                </span>
            </div>

            <!-- SAMBUTAN -->
            @if ($item->sambutan)
                <div class="mt-2 text-xs text-blue-600 flex gap-1 items-center">
                    <i class="fa-solid fa-microphone"></i>
                    {{ $item->sambutan->nama }}
                </div>
            @endif

            <!-- PENGURUS -->
            @if ($item->ikutKegiatan->count())
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach ($item->ikutKegiatan->take(3) as $ikut)
                        <span class="text-[10px] bg-gray-100 px-2 py-1 rounded-full">
                            {{ $ikut->pengurus->nama }}
                        </span>
                    @endforeach

                    @if ($item->ikutKegiatan->count() > 3)
                        <span class="text-[10px] text-gray-400">
                            +{{ $item->ikutKegiatan->count() - 3 }}
                        </span>
                    @endif
                </div>
            @endif

            <!-- ACTION LOGIC -->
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
