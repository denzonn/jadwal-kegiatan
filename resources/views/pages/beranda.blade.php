@extends('layouts.app')

@section('title')
    Beranda - Agenda Kegiatan PPGT KMTr 2026
@endsection

@section('page_title', 'Beranda')

@section('content')
    <div class="bg-background flex flex-col flex-1 pb-10 pt-6 px-4 md:px-6 w-full">

        <!-- Header + Tombol -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl md:text-2xl font-semibold text-gray-800">
                Daftar Kegiatan
            </h1>

            <!-- Desktop only -->
            <a href="javascript:void(0)" onclick="showModal('#modalKegiatan')"
                class="hidden md:inline-flex bg-primary text-white px-4 py-2 rounded-xl shadow">
                + Tambah
            </a>
        </div>

        <!-- FLOATING BUTTON (MOBILE) -->
        <div class="md:hidden fixed bottom-6 right-6 z-40">
            <button onclick="showModal('#modalKegiatan')"
                class="bg-primary w-14 h-14 rounded-full shadow-xl flex items-center justify-center text-white text-xl active:scale-95 transition">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <!-- ===================== -->
        <!-- 📱 MOBILE (CARD LIST) -->
        <!-- ===================== -->
        <div class="space-y-6 md:hidden">

            @forelse ($kegiatan as $tanggal => $items)
                <div class="space-y-3">

                    <!-- HEADER TANGGAL -->
                    <div class="text-xs font-semibold text-primary bg-primary/10 px-3 py-1 rounded-full inline-block">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                    </div>

                    @foreach ($items as $item)
                        <div onclick="openDetail(this)" data-nama="{{ $item->nama_kegiatan }}"
                            data-status="{{ $item->status }}" data-sambutan="{{ $item->sambutan->nama ?? '' }}"
                            data-pengurus='@json($item->ikutKegiatan->map(fn($i) => $i->pengurus->nama))'
                            class="bg-white p-4 rounded-2xl shadow-md border border-gray-100 active:scale-[0.98] transition cursor-pointer relative overflow-hidden">

                            <!-- indicator -->
                            <div
                                class="absolute left-0 top-0 bottom-0 w-1
            {{ $item->status == 'Selesai' ? 'bg-green-500' : 'bg-yellow-400' }}">
                            </div>

                            <div class="pl-2">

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

                                <!-- sambutan -->
                                @if ($item->sambutan)
                                    <div class="mt-2 text-xs text-blue-600 flex gap-1 items-center">
                                        <i class="fa-solid fa-microphone"></i>
                                        {{ $item->sambutan->nama }}
                                    </div>
                                @endif

                                <!-- pengurus (ringkas) -->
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

                            </div>
                        </div>
                    @endforeach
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

        </div>

        <div class="hidden md:block space-y-8">

            @forelse ($kegiatan as $tanggal => $items)

                <!-- WRAPPER -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

                    <!-- HEADER -->
                    <div class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-primary to-primary/80">
                        <div>
                            <h2 class="font-semibold text-white text-lg">
                                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                            </h2>
                            <p class="text-xs text-white/80 mt-1">
                                Jadwal kegiatan
                            </p>
                        </div>

                        <span class="text-xs bg-white/20 text-white px-3 py-1 rounded-full backdrop-blur">
                            {{ count($items) }} kegiatan
                        </span>
                    </div>

                    <!-- LIST -->
                    <div class="divide-y">

                        @foreach ($items as $item)
                            <div onclick="openDetail(this)" data-nama="{{ $item->nama_kegiatan }}"
                                data-status="{{ $item->status }}" data-sambutan="{{ $item->sambutan->nama ?? '' }}"
                                data-pengurus='@json($item->ikutKegiatan->map(fn($i) => $i->pengurus->nama))'
                                class="group flex items-center justify-between px-6 py-5 hover:bg-gray-50 transition cursor-pointer">

                                <div class="flex-1">

                                    <h3 class="font-semibold text-gray-800 group-hover:text-primary">
                                        {{ $item->nama_kegiatan }}
                                    </h3>

                                    @if ($item->sambutan)
                                        <div class="mt-2 text-xs text-blue-600 flex gap-1 items-center">
                                            <i class="fa-solid fa-microphone"></i>
                                            {{ $item->sambutan->nama }}
                                        </div>
                                    @endif

                                    @if ($item->ikutKegiatan->count())
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            @foreach ($item->ikutKegiatan->take(3) as $ikut)
                                                <span class="text-xs bg-gray-100 px-2 py-1 rounded-full">
                                                    {{ $ikut->pengurus->nama }}
                                                </span>
                                            @endforeach

                                            @if ($item->ikutKegiatan->count() > 3)
                                                <span class="text-xs text-gray-400">
                                                    +{{ $item->ikutKegiatan->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif

                                </div>

                                <span
                                    class="text-xs px-3 py-1 rounded-full
            {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                    {{ $item->status }}
                                </span>
                            </div>
                        @endforeach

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

        </div>
    </div>

    @include('modals.kegiatan')
    @include('modals.input-pengurus')
    @include('modals.detail-mengikuti')
@endsection

@push('addon-script')
    <script>
        window.showModal = showModal;
        window.closeModal = closeModal;

        $(document).on("click", ".modal-backdrop", function(e) {
            if ($(e.target).is(".modal-backdrop")) {
                closeModal("#" + $(this).attr("id"));
            }
        });

        $(document).on("keydown", function(e) {
            if (e.key === "Escape") {
                $(".modal-backdrop:visible").each(function() {
                    closeModal("#" + this.id);
                });
            }
        });

        $(document).on("click", ".btn-delete", function() {
            console.log("klik delete"); // DEBUG

            let form = $(this).closest("form");

            Swal.fire({
                title: "Yakin?",
                text: "Data kegiatan akan dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal",
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        $(document).on("click", ".btn-selesai", function() {
            let id = $(this).data("id");

            $("#kegiatan_id").val(id);

            // set action form
            $("#formSelesai").attr("action", "/kegiatan/" + id + "/selesai");

            showModal("#modalInputPengurus");
        });

        function openDetail(el) {
            const nama = el.dataset.nama;
            const status = el.dataset.status;
            const sambutan = el.dataset.sambutan;
            const pengurus = JSON.parse(el.dataset.pengurus || "[]");

            $("#detailNama").text(nama);

            // status
            let statusEl = $("#detailStatus");
            statusEl.text(status);

            if (status === "Selesai") {
                statusEl.attr("class", "inline-block mt-2 text-xs px-3 py-1 rounded-full bg-green-100 text-green-600");
            } else {
                statusEl.attr("class", "inline-block mt-2 text-xs px-3 py-1 rounded-full bg-yellow-100 text-yellow-600");
            }

            // sambutan
            if (sambutan) {
                $("#wrapSambutan").removeClass("hidden");
                $("#detailSambutan").html(`<i class="fa-solid fa-microphone"></i> ${sambutan}`);
            } else {
                $("#wrapSambutan").addClass("hidden");
            }

            // pengurus
            let html = "";
            pengurus.forEach(n => {
                html += `
            <div class="flex items-center gap-2 bg-gray-100 px-3 py-1.5 rounded-full text-sm">
                <div class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs font-semibold">
                    ${n.charAt(0).toUpperCase()}
                </div>
                ${n}
            </div>
        `;
            });

            $("#detailPengurus").html(html);

            showModal("#modalDetail");
        }
    </script>
@endpush
