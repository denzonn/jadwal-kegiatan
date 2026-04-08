@php
    $role = auth()->user()->role ?? '';
@endphp

<!-- BUTTON HAMBURGER (MOBILE ONLY) -->
<button id="openSidebar"
    class="md:hidden absolute  top-4 left-4 z-50 bg-primary text-white w-10 h-10 p-2 rounded-lg shadow-lg
           transition-all duration-300 opacity-100">
    <i class="fa-solid fa-bars"></i>
</button>

<!-- OVERLAY (MOBILE ONLY) -->
<div id="sidebarOverlay" class="absolute inset-0 bg-black/50 z-40 hidden md:hidden"></div>

<!-- SIDEBAR -->
<div id="sidebar"
    class="bg-primary text-white min-h-screen flex flex-col shadow-lg w-full
           fixed md:static top-0 left-0 z-50
           transform -translate-x-full md:translate-x-0
           transition-transform duration-300 ease-in-out">

    <!-- LOGO -->
    <div class="flex items-center justify-between border-b border-white/20 py-4 px-4">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10">
            <span class="text-xl font-bold">HR FAMINDO</span>
        </div>

        <!-- CLOSE BUTTON MOBILE -->
        <button id="closeSidebar" class="md:hidden text-xl">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- MENU -->
    <nav class="flex-1 px-3 py-4 space-y-2 text-lg">

        <!-- Dashboard -->
        <a href="{{ route('beranda') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-md transition
                {{ request()->routeIs('beranda') ? 'bg-white text-primary' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gauge"></i>
            Beranda
        </a>

    </nav>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}" class="p-4 mt-auto border-t border-white/20">
        @csrf
        <button type="submit"
            class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-md border bg-white text-red-500  transition">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </button>
    </form>

</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("sidebarOverlay");
        const openBtn = document.getElementById("openSidebar");
        const closeBtn = document.getElementById("closeSidebar");

        openBtn?.addEventListener("click", () => {
            sidebar.classList.remove("-translate-x-full");
            overlay.classList.remove("hidden");
        });

        closeBtn?.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });

        overlay?.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });

        // Dropdown
        document.querySelectorAll(".dropdown-toggle").forEach((toggle) => {
            toggle.addEventListener("click", () => {
                const menu = toggle.parentElement.querySelector(".dropdown-menu");
                const icon = toggle.querySelector(".dropdown-icon");

                menu.classList.toggle("hidden");
                icon.classList.toggle("fa-chevron-down");
                icon.classList.toggle("fa-chevron-up");
            });
        });
    });
</script>
