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
            <a href="javascript:void(0)" onclick="resetModalKegiatan(); showModal('#modalKegiatan')"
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

        <!-- WRAPPER -->
        <div id="kegiatanWrapper">

            <div id="kegiatanMobile" class="space-y-6 md:hidden mb-16"></div>

            <div id="kegiatanDesktop" class="hidden md:block space-y-8"></div>

        </div>

        <!-- SKELETON -->
        <div id="skeletonLoader" class="space-y-4 hidden">
            @for ($i = 0; $i < 4; $i++)
                <div class="animate-pulse bg-white p-4 rounded-2xl shadow-md border border-gray-100">
                    <div class="h-4 bg-gray-200 rounded w-1/4 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-2/4 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/3"></div>
                </div>
            @endfor
        </div>

    </div>

    @include('modals.kegiatan')
    @include('modals.input-pengurus')
    @include('modals.detail-mengikuti')
@endsection

@push('addon-script')
    <script>
        let page = 1;
        let loading = false;
        let hasMore = true;

        $(document).ready(function() {
            loadData();

            $(window).on("scroll", function() {
                if (loading || !hasMore) return;

                if ($(window).scrollTop() + $(window).height() + 100 >= $(document).height()) {
                    page++;
                    loadData();
                }
            });
        });

        function loadData() {
            loading = true;
            $("#skeletonLoader").removeClass("hidden");

            $.ajax({
                url: "{{ route('beranda') }}",
                data: {
                    page
                },
                success: function(res) {

                    // ✅ INI FIX UTAMA (bukan renderManual lagi)
                    $("#kegiatanMobile").append(res.mobile);
                    $("#kegiatanDesktop").append(res.desktop);

                    hasMore = res.hasMore;
                },
                complete: function() {
                    loading = false;
                    $("#skeletonLoader").addClass("hidden");
                }
            });
        }
    </script>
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

        function handleCardClick(e, el) {
            if ($(e.target).closest('.action-area').length) {
                return;
            }

            openDetail(el);
        }

        function openEditKegiatan(el) {
            const id = el.dataset.id;
            const nama = el.dataset.nama;
            const tanggal = el.dataset.tanggal;

            // ubah form action
            $("#formKegiatan").attr("action", "/kegiatan/" + id);

            // set method PUT
            $("#methodField").val("PUT");

            // isi form
            $("#inputNama").val(nama);
            $("#inputTanggal").val(tanggal);

            // ubah title
            $("#modalKegiatan h2").text("Edit Kegiatan");

            showModal("#modalKegiatan");
        }

        function resetModalKegiatan() {
            $("#formKegiatan").attr("action", "{{ route('kegiatan.store') }}");
            $("#methodField").val("POST");

            $("#inputNama").val("");
            $("#inputTanggal").val("");

            $("#modalKegiatan h2").text("Tambah Kegiatan");
        }

        function openInputPengurus(el) {
            const id = el.dataset.id;
            const selectedPengurus = JSON.parse(el.dataset.pengurus || "[]");
            const sambutanId = el.dataset.sambutan;

            $("#kegiatan_id").val(id);
            $("#formSelesai").attr("action", "/kegiatan/" + id + "/selesai");

            // reset dulu semua checkbox
            $("input[name='pengurus[]']").prop("checked", false);

            // centang yg sudah ada
            selectedPengurus.forEach(id => {
                $("input[name='pengurus[]'][value='" + id + "']").prop("checked", true);
            });

            // set sambutan
            $("select[name='sambutan_id']").val(sambutanId);

            showModal("#modalInputPengurus");
        }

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
