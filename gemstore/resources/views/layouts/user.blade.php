<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Toko Buku') }}</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- SweetAlert2 --}}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet" />

    {{-- FIX BACKGROUND BIKIN FULL UNGU --}}
    <style>
        body {
            background-color: #F3E8FF !important; /* pastel ungu */
        }

        main {
            background-color: #F3E8FF !important; /* biar area atas/bawah card ga putih */
            min-height: 100vh;
        }
    </style>
</head>

<body class="text-[#4B3B6B] font-sans min-h-screen">

    <div id="app">

        {{-- Navbar --}}
        <nav class="bg-[#FFFFFF] shadow fixed top-0 w-full z-50 border-b border-[#E4D5FA]">
            <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">

                {{-- Kiri Logo --}}
                <a href="{{ url('/user/dashboard') }}" class="text-xl font-bold text-[#4B3B6B]">
                    📚 {{ Auth::user()->name }}
                </a>

                {{-- Menu --}}
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('user.dashboard') }}"
                        class="{{ request()->routeIs('user.dashboard') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF] font-medium' }}">
                        Home
                    </a>

                    <a href="{{ route('user.about') }}"
                        class="{{ request()->routeIs('user.about') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF] font-medium' }}">
                        About Us
                    </a>

                    <a href="{{ route('user.cart') }}"
                        class="{{ request()->routeIs('user.cart') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF] font-medium' }}">
                        Cart
                    </a>

                    <a href="{{ route('user.transactions') }}"
                        class="{{ request()->routeIs('user.transactions') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF] font-medium' }}">
                        History
                    </a>

                    {{-- Chat --}}
                    <a href="{{ route('user.chat') }}"
                        class="{{ request()->routeIs('user.chat') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF] font-medium' }} relative">
                        Chat
                        @if (!empty($unreadChats) && $unreadChats > 0)
                            <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $unreadChats }}
                            </span>
                        @endif
                    </a>
                </div>

                {{-- Dropdown --}}
                <div class="relative">
                    <button type="button" class="text-[#4B3B6B] hover:text-[#7B4FFF] focus:outline-none"
                        onclick="toggleDropdown()">
                        <div class="space-y-1">
                            <span class="block w-6 h-0.5 bg-[#4B3B6B]"></span>
                            <span class="block w-6 h-0.5 bg-[#4B3B6B]"></span>
                            <span class="block w-6 h-0.5 bg-[#4B3B6B]"></span>
                        </div>
                    </button>

                    <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded shadow text-[#4B3B6B] border border-[#E4D5FA] z-50">
                        <a href="{{ route('logout') }}"
                            class="block px-4 py-2 hover:bg-[#F0E4FF]"
                            id="logout-btn">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        {{-- KONTEN --}}
        <main class="pt-32 pb-10">
            @yield('content')
        </main>

    </div>

    {{-- Script Dropdown --}}
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownMenu');
            dropdown.classList.toggle('hidden');
        }

        // SweetAlert Logout
        document.addEventListener("DOMContentLoaded", function () {
            const logoutBtn = document.getElementById("logout-btn");
            logoutBtn.addEventListener("click", function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah yakin mau keluar?',
                    text: "Kamu akan logout dari akun ini.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#A855F7',
                    cancelButtonColor: '#6B21A8',
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            });
        });
    </script>
</body>
</html>
