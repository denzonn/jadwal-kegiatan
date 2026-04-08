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
                        <div
                            class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 active:scale-[0.98] transition">

                            <!-- Judul -->
                            <div class="flex justify-between items-start">
                                <h3 class="font-semibold text-gray-800 leading-tight">
                                    {{ $item->nama_kegiatan }}
                                </h3>

                                <!-- Status -->
                                <span
                                    class="text-xs px-2 py-1 rounded-full
                        {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                    {{ $item->status ?? '-' }}
                                </span>
                            </div>

                            <!-- Info -->
                            <div class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                                <i class="fa-regular fa-clock"></i>
                                <span>Kegiatan terjadwal</span>
                            </div>

                            <!-- Action -->
                            <div class="flex justify-end mt-3 gap-3 text-sm">
                                <button type="button"
                                    class="btn-selesai w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center"
                                    data-id="{{ $item->id }}">
                                    <i class="fa-solid fa-check"></i>
                                </button>

                                <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST"
                                    class="form-delete">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                        class="btn-delete w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </form>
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

        <div class="hidden md:block space-y-6">

            @forelse ($kegiatan as $tanggal => $items)

                <!-- WRAPPER -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                    <!-- HEADER TANGGAL -->
                    <div class="flex items-center justify-between px-6 py-4 bg-primary  border-b">
                        <h2 class="font-semibold text-white">
                            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                        </h2>

                        <span class="text-xs text-gray-100">
                            {{ count($items) }} kegiatan
                        </span>
                    </div>

                    <!-- LIST -->
                    <div class="divide-y">

                        @foreach ($items as $item)
                            <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition">

                                <!-- LEFT -->
                                <div>
                                    <h3 class="font-medium text-gray-800">
                                        {{ $item->nama_kegiatan }}
                                    </h3>

                                    <div class="mt-1">
                                        <span
                                            class="text-xs px-2 py-1 rounded-full
                                    {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                            {{ $item->status }}
                                        </span>
                                    </div>
                                </div>

                                <!-- RIGHT ACTION -->
                                <div class="flex items-center gap-2">

                                    <!-- SELESAI -->
                                    <button type="button"
                                        class="btn-selesai px-3 py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white text-sm flex items-center gap-1 transition"
                                        data-id="{{ $item->id }}">
                                        <i class="fa-solid fa-check text-xs"></i>
                                        Selesai
                                    </button>

                                    <!-- DELETE -->
                                    <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST"
                                        class="form-delete">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                            class="btn-delete px-3 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm flex items-center gap-1 transition">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>

            @empty
                <!-- EMPTY -->
                <div class="flex flex-col items-center justify-center text-center mt-20">
                    <div class="text-6xl mb-4">📭</div>
                    <h2 class="text-gray-700 font-semibold text-xl">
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
    </script>
@endpush
