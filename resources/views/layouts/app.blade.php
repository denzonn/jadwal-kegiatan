<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>@yield('title')</title>

    {{-- Style --}}
    @include('includes.style')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>

<body class="font-poppins text-gray-800 bg-gray-100 overflow-x-hidden"
    data-page="{{ trim($__env->yieldContent('page')) }}" data-toast-success="{{ session('toast_success') }}"
    data-toast-error="{{ session('error') }}">
    <section id="content" class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="md:w-[18vw] min-h-screen relative md:fixed top-0 left-0 z-40 bg-white">
            @include('includes.sidebar')
        </aside>

        <!-- Main Content -->
        <main class="w-full md:ml-[18vw] md:w-[calc(100vw-18vw)] flex flex-col">

            <div class="flex justify-between items-center px-6 py-4">
                <div class=" text-lg font-semibold text-gray-100 md:text-gray-700">
                    @yield('page_title')
                </div>
                @include('includes.admin.navbar')
            </div>

            @yield('content')
        </main>

    </section>

    @include('includes.script')

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // Smooth scroll saat klik link navbar
            document.querySelectorAll(".scroll-link").forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();
                    const targetId = this.dataset.target;
                    const currentPath = window.location.pathname;

                    if (currentPath === "/" || currentPath === "/index") {
                        // scroll langsung
                        const section = document.getElementById(targetId);
                        if (section) {
                            section.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    } else {
                        // simpan target, redirect ke base
                        localStorage.setItem("scrollToId", targetId);
                        window.location.href = "/";
                    }
                });
            });

            // Scroll setelah load (reload dari halaman lain)
            window.addEventListener("load", function() {
                let targetId = localStorage.getItem("scrollToId") || window.location.hash.replace("#", "");
                if (targetId) {
                    const section = document.getElementById(targetId);
                    if (section) {
                        setTimeout(() => {
                            section.scrollIntoView({
                                behavior: "smooth",
                                block: "start"
                            });
                        }, 100); // delay sedikit supaya layout siap
                    }
                    localStorage.removeItem("scrollToId");
                }
            });
        });
    </script>

    @stack('addon-script')

    @if (session('toast_success'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            Toast.fire({
                icon: 'success',
                title: "{{ session('toast_success') }}"
            });
        </script>
    @endif
</body>

</html>
