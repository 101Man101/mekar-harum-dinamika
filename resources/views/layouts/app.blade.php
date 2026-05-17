<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PT Mekar Harum Dinamika') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Mengatur lebar slider menjadi sangat tipis */
            .custom-scrollbar::-webkit-scrollbar {
                width: 4px;
            }
            /* Membuat jalur slider (background) menjadi transparan/menghilang */
            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }
            /* Mengubah warna batang slider menjadi gelap transparan dengan ujung membulat */
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background-color: rgba(71, 85, 105, 0.3); /* Warna slate-600 transparan */
                border-radius: 10px;
            }
            /* Membuat batang slider sedikit lebih menyala saat kursor diarahkan (hover) */
            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background-color: rgba(71, 85, 105, 0.6);
            }
            /* Dukungan khusus untuk browser Firefox */
            .custom-scrollbar {
                scrollbar-width: thin;
                scrollbar-color: rgba(71, 85, 105, 0.3) transparent;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-900 bg-slate-50">
        
        <div x-data="{ sidebarOpen: false }" class="flex flex-col md:flex-row h-screen overflow-hidden bg-slate-50">
            
            @include('layouts.navigation')

            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                
                @if (isset($header))
                    <header class="bg-white border-b border-slate-200 shadow-sm z-10 hidden md:block">
                        <div class="px-6 py-5">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="w-full flex-grow p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- DI SINI TEMPAT SCRIPT CHART.JS AKAN DIMUNCULKAN -->
        @stack('scripts')
        
    </body>
</html>