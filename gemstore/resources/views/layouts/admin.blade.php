<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            padding-top: 70px;
            background-color: #F3E8FF !important; /* pastel ungu */
        }
        main {
            background-color: #F3E8FF !important;
            min-height: 100vh;
        }
    </style>
</head>

<body class="bg-[#F3E8FF] text-[#4B3B6B] min-h-screen">

<div id="app">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-sm fixed top-0 w-full z-50 border-b border-[#E4D5FA]">
        <div class="relative container mx-auto px-6 py-3 flex justify-between items-center">

            {{-- KETERANGAN ADMIN PANEL DI KIRI --}}
            <div class="text-[#7B4FFF] font-bold text-lg">
                Admin
            </div>

            {{-- MENU NAV TENGAH --}}
            <div class="absolute left-1/2 transform -translate-x-1/2 flex space-x-6 text-sm font-semibold">

                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                    Beranda
                </a>

                <a href="{{ route('admin.about') }}"
                   class="{{ request()->routeIs('admin.about') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                    About Us
                </a>

                <a href="{{ route('admin.produk.index') }}"
                   class="{{ request()->routeIs('admin.produk.*') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                    Produk
                </a>

                <a href="{{ route('admin.kategori.index') }}"
                   class="{{ request()->routeIs('admin.kategori.*') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                    Kategori
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users.index') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                    Pengguna
                </a>

                <a href="{{ route('admin.transactions.index') }}"
                   class="{{ request()->routeIs('admin.transactions.*') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                    Konfirmasi
                </a>

                {{-- Notifikasi Chat --}}
                @php
                    use App\Models\Message;
                    $jumlahChatBaru = Message::where('receiver_id', auth()->id())
                                             ->where('is_read', false)
                                             ->count();
                @endphp
                <div class="relative">
                    <a href="{{ route('admin.users.chat') }}"
                       class="{{ request()->routeIs('admin.users.chat') ? 'text-[#7B4FFF] font-bold' : 'text-[#4B3B6B] hover:text-[#7B4FFF]' }}">
                        Chat
                    </a>
                    @if($jumlahChatBaru > 0)
                        <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                            {{ $jumlahChatBaru }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- DROPDOWN KANAN (LOGOUT) --}}
            <div class="relative">
                <button class="focus:outline-none" id="dropdownMenuButton">
                    <div class="w-6 h-5 flex flex-col justify-between">
                        <span class="block h-[3px] bg-[#4B3B6B] rounded"></span>
                        <span class="block h-[3px] bg-[#4B3B6B] rounded"></span>
                        <span class="block h-[3px] bg-[#4B3B6B] rounded"></span>
                    </div>
                </button>

                <ul id="dropdownRight" class="hidden absolute right-0 mt-2 w-32 bg-white border border-[#E4D5FA] rounded shadow-md z-10">
                    <li>
                        <a href="#"
                           class="block px-4 py-2 text-sm text-[#4B3B6B] hover:bg-[#F0E4FF]"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>

            {{-- FORM LOGOUT --}}
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>

        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <main class="pt-6 px-4 md:px-10">
        @yield('content')
    </main>

</div>

{{-- SCRIPT DROPDOWN --}}
<script>
    const toggleBtn = document.getElementById('dropdownMenuButton');
    const dropdown = document.getElementById('dropdownRight');
    toggleBtn.addEventListener('click', () => {
        dropdown.classList.toggle('hidden');
    });
</script>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('logout_success'))
<script>
    Swal.fire({
        title: 'Logout Berhasil!',
        text: '{{ session('logout_success') }}',
        icon: 'success',
        confirmButtonText: 'OK',
        confirmButtonColor: '#7B4FFF'
    });
</script>
@endif

</body>
</html>
