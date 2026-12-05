<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' - CVMOI' : 'CVMOI | Nền tảng tuyển dụng & Việc làm' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/cvmoi-mark.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Google Fonts: Montserrat -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="hyperos-body font-sans text-[#142B47] antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10">
            <div class="mb-6 text-center">
                <a href="{{ url('/') }}" aria-label="Trang chủ CVMOI" class="inline-flex flex-col items-center gap-1.5 group">
                    <x-application-logo class="h-12 sm:h-14 w-auto group-hover:scale-105 transition-transform duration-300" />
                    <span class="block text-xs font-semibold text-[#142B47]/75">Nền tảng tuyển dụng &amp; Việc làm trực tuyến</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md glass-surface-strong rounded-[24px] p-6 sm:p-8 animate-hyperos-in">
                {{ $slot }}
            </div>

            <div class="mt-6 flex items-center gap-4 text-xs sm:text-sm font-semibold text-[#142B47]/80">
                <a href="{{ route('jobs.index') }}" class="hover:text-[#2A81CB] transition">Tìm việc làm</a>
                <span aria-hidden="true">•</span>
                <a href="{{ url('/') }}" class="hover:text-[#2A81CB] transition">Trang chủ</a>
            </div>
        </div>
    </body>
</html>
