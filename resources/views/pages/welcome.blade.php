@extends('layouts.main')

@section('title')
    Beranda - Agenda Kegiatan PPGT KMTr 2026
@endsection

@section('page_title', 'Beranda')

@section('content')
    <div class="bg-background flex flex-col flex-1 pb-10 pt-6 px-4 md:px-6 w-full">

        <!-- Header + Tombol -->
        <div class="flex items-center bg-primary text-white px-4 py-2 rounded-xl justify-between mb-6">
            <h1 class="text-xl md:text-2xl font-semibold">
                Daftar Kegiatan
            </h1>
        </div>

        <!-- WRAPPER -->
        <div id="kegiatanWrapper">

            <!-- MOBILE -->
            <div id="kegiatanMobile" class="space-y-6 md:hidden"></div>

            <!-- DESKTOP -->
            <div id="kegiatanDesktop" class="hidden md:block space-y-8"></div>

        </div>

        <!-- SKELETON -->
        <div id="skeletonLoader" class="space-y-4 hidden mt-4">
            @for ($i = 0; $i < 4; $i++)
                <div class="animate-pulse bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <div class="h-4 bg-gray-200 rounded w-1/3 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                </div>
            @endfor
        </div>
    </div>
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
                url: "{{ route('home') }}",
                data: {
                    page
                },
                success: function(res) {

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
@endpush
