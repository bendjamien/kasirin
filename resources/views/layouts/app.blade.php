<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kasirin') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- SweetAlert2 (Premium Notifications) -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- QRCode JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#F8FAFC] text-gray-900" x-data="{ sidebarOpen: false }">
        
        <div class="flex h-screen overflow-hidden">
            
            <!-- SIDEBAR -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-[#251A4A]/50 backdrop-blur-sm transition-opacity md:hidden" style="display: none;"></div>
            
            <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-72 transform transition duration-300 md:relative md:translate-x-0">
                @include('layouts.sidebar')
            </div>

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col overflow-hidden relative bg-[#F8FAFC]">
                
                @include('layouts.topbar', ['title' => $header ?? null])

                <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-8">
                    {{ $slot }}
                </main>
            </div>

        </div>

        @if(session('success'))
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    Toast.fire({ icon: 'success', title: "{{ session('success') }}" });
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    Toast.fire({ icon: 'error', title: "{{ session('error') }}" });
                });
            </script>
        @endif

        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        </script>
    </body>
</html>
