<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Konsultasi Akademik')</title>

    {{-- Memuat Tailwind CSS --}}
    <link rel="stylesheet" href="{{ asset('tailwind/output.css') }}">

    {{-- Memuat Font Inter dari Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Memuat Alpine.js (untuk interaktivitas seperti sidebar mobile) --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #1f2937;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #6b21a8;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #8b5cf6;
        }
    </style>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex antialiased">
<div class="flex flex-1 w-full min-h-screen">
    @yield('sidebar')

    <div id="sidebarBackdrop" class="fixed inset-0 backdrop-blur-sm bg-white/20 z-30 md:hidden hidden"></div>

    <div class="flex flex-col flex-grow overflow-hidden">
        @include('layouts.partials.header')

        <main class="flex-grow px-4 py-6 md:px-8 md:py-8 transition-all duration-300 overflow-y-auto bg-white shadow-md">
            @yield('content')
        </main>

        @include('layouts.partials.footer')
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebarToggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const toggleIconPath = sidebarToggleBtn?.querySelector('svg path');
        const hamburgerPath = "M4 6h16M4 12h16M4 18h16";
        const closePath = "M6 18L18 6M6 6l12 12";

        const openSidebar = () => {
            if (sidebar) {
                sidebar.classList.remove('-translate-x-full');
                sidebarBackdrop?.classList.remove('hidden');
                if (toggleIconPath) {
                    toggleIconPath.setAttribute('d', closePath);
                }
            }
        };

        const closeSidebar = () => {
            if (sidebar) {
                sidebar.classList.add('-translate-x-full');
                sidebarBackdrop?.classList.add('hidden');
                if (toggleIconPath) {
                    toggleIconPath.setAttribute('d', hamburgerPath);
                }
            }
        };

        const toggleSidebar = () => {
            if (sidebar?.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        };

        sidebarToggleBtn?.addEventListener('click', toggleSidebar);
        sidebarBackdrop?.addEventListener('click', closeSidebar);
        const internalCloseBtn = document.getElementById('closeSidebar');
        internalCloseBtn?.addEventListener('click', closeSidebar);

        const setInitialState = () => {
            if (window.innerWidth >= 768) {
                sidebar?.classList.remove('-translate-x-full');
                sidebarBackdrop?.classList.add('hidden');
                if (toggleIconPath) {
                    toggleIconPath.setAttribute('d', hamburgerPath);
                }
            } else {
                if (!sidebar?.classList.contains('-translate-x-full')) {
                    sidebarBackdrop?.classList.remove('hidden');
                    if (toggleIconPath) {
                        toggleIconPath.setAttribute('d', closePath);
                    }
                } else {
                    sidebar?.classList.add('-translate-x-full');
                    sidebarBackdrop?.classList.add('hidden');
                    if (toggleIconPath) {
                        toggleIconPath.setAttribute('d', hamburgerPath);
                    }
                }
            }
        };

        setInitialState();
        window.addEventListener('resize', setInitialState);
    });
</script>
</body>
</html>
