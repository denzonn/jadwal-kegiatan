@extends('layouts.main')

@section('title')
    Login - Agenda Kegiatan PPGT KMTr 2026
@endsection

@push('addon-style')
    <style>
        .login-bg {
            background-image: url('{{ asset('images/background.jpeg') }}');
        }

        @media (max-width: 768px) {
            .login-bg {
                background-image: url('{{ asset('images/background-mobile.png') }}');
            }
        }
    </style>
@endpush

@section('content')
    <div
        class="login-bg relative flex items-center justify-center min-h-screen w-full text-white overflow-hidden bg-cover bg-center">

        <!-- Ornamen Background (opsional) -->
        <div class="absolute inset-0 opacity-20 bg-black bg-repeat bg-center"></div>

        <!-- Konten Utama -->
        <div class="relative z-10 flex flex-col items-center justify-center px-4">
            <!-- Logo dan Judul -->
            <div class="text-center mb-8">
                <div class="flex flex-row">
                    <img src="{{ asset('images/logo.png') }}" class="mx-auto h-16 mb-3 drop-shadow-lg" alt="Camp Paskah Logo">
                </div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-wide">AGENDA KEGIATAN <div
                        class="text-yellow-300 font-bold">
                        PPGT KMTr
                        2026</div>
                </h1>
            </div>

            <!-- Card Form -->
            <div
                class="backdrop-blur-xl bg-white/20 border border-white/30 shadow-2xl rounded-3xl p-8 sm:p-10 w-full max-w-md text-white">

                <h2 class="text-center text-xl font-semibold mb-6 text-white">
                    Login ke Akun Anda
                </h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm mb-1 text-white/80">Email</label>
                        <input type="email" placeholder="Masukkan Email" name="email" id="email"
                            class="w-full px-4 py-2 rounded-lg bg-white/20 border border-white/30 placeholder-white/60 text-white focus:ring-2 focus:ring-yellow-300 outline-none transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <label for="password" class="block text-sm mb-1 text-white/80">Password</label>
                        <input type="password" placeholder="Masukkan Password" name="password" id="password"
                            class="w-full px-4 py-2 rounded-lg bg-white/20 border border-white/30 placeholder-white/60 text-white focus:ring-2 focus:ring-yellow-300 outline-none transition">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
                    </div>

                    <!-- Button -->
                    <div class="mt-6">
                        <button
                            class="w-full py-2 rounded-lg bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold shadow-lg transition">
                            Log in
                        </button>
                    </div>
                </form>

                <p class="text-xs text-white/70 mt-6 text-center">
                    &copy; 2026 Camp Paskah PPGT KMTr.
                </p>
            </div>
        </div>
    </div>
@endsection
