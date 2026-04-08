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

                    <!-- HEADER TANGGAL -->
                    <div class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-primary to-primary/80">
                        <div>
                            <h2 class="font-semibold text-white text-lg">
                                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                            </h2>
                            <p class="text-xs text-white/80 mt-1">
                                Jadwal kegiatan hari ini
                            </p>
                        </div>

                        <span class="text-xs bg-white/20 text-white px-3 py-1 rounded-full backdrop-blur">
                            {{ count($items) }} kegiatan
                        </span>
                    </div>

                    <!-- LIST -->
                    <div class="divide-y">

                        @foreach ($items as $item)
                            <div
                                class="group flex items-center justify-between px-6 py-5 hover:bg-gray-50 transition relative">

                                <!-- LEFT -->
                                <div class="flex items-start gap-4">

                                    <!-- Indicator -->
                                    <div
                                        class="w-1.5 h-12 rounded-full
                                {{ $item->status == 'Selesai' ? 'bg-green-500' : 'bg-yellow-400' }}">
                                    </div>

                                    <div>
                                        <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">
                                            {{ $item->nama_kegiatan }}
                                        </h3>

                                        <div class="mt-2 flex items-center gap-3 text-sm text-gray-500">
                                            <span class="flex items-center gap-1">
                                                <i class="fa-regular fa-calendar"></i>
                                                Terjadwal
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- RIGHT -->
                                <div class="flex items-center gap-3">

                                    <span
                                        class="text-xs px-3 py-1 rounded-full font-medium
                                {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                        {{ $item->status }}
                                    </span>

                                    <!-- Arrow -->
                                    <i
                                        class="fa-solid fa-chevron-right text-gray-400 group-hover:translate-x-1 transition"></i>
                                </div>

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
@endsection
