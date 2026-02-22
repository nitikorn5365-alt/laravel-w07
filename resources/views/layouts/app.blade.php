<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('tag', 'EBD-W04')</title>

    {{-- ถ้าโปรเจกต์มี Vite (Laravel + Tailwind แบบมาตรฐาน) --}}
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- ทางลัดสำหรับงานเรียน: Tailwind CDN --}}
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    {{-- เพิ่ม CSS เฉพาะหน้าได้ --}}
    @yield('styles')
    @stack('styles')

    {{-- Base style ช่วยให้ตาราง "ตรงช่อง" มากขึ้น แม้ class เดิมจะหลวม --}}
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; vertical-align: middle; }
    </style>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-blue-600 text-white shadow">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center font-bold">
                    E
                </div>
                <h1 class="text-lg md:text-xl font-bold tracking-wide">EBD-ID-W07</h1>
            </div>
            <div class="flex items-center gap-2 md:gap-4 text-sm md:text-base">
                 @php
                   $isExpertPerson = request()->routeIs('expert_person.index');
                    $isStaff = request()->routeIs('staff.index');
                @endphp

                <a href="{{ url('/expert_person') }}"
                   class="px-3 py-2 rounded-md hover:bg-white/15 transition {{ $isExpertPerson ? 'bg-white/20 font-semibold' : '' }}">
                    Expert Person
                 <a href="{{ url('/staff') }}"
                   class="px-3 py-2 rounded-md hover:bg-white/15 transition {{ $isStaff ? 'bg-white/20 font-semibold' : '' }}">
                    Staff
                </a>
            </div>
        </div>
    </nav>

    {{-- Header --}}
    <header class="container mx-auto px-6 mt-8">
        <div class="bg-white rounded-lg shadow p-6">
            @yield('header')
        </div>
    </header>

    {{-- Content --}}
    <main class="container mx-auto px-6 mt-6 flex-1">
        <div class="bg-white rounded-lg shadow p-6">
            @yield('content')
            
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mt-10 py-4 text-center text-sm text-gray-500">
        © {{ date('Y') }} EBD Web Development
    </footer>

    {{-- เพิ่ม JS เฉพาะหน้าได้ --}}
    @yield('scripts')
    @stack('scripts')
</body>
</html>