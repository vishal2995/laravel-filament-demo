<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Livewire v3 feature: Livewire scripts -->
    @livewireStyles
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div>
            <a href="/">
                <h1 class="text-4xl font-bold text-gray-900">{{ config('app.name', 'Laravel') }}</h1>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <!-- Livewire v3 feature: Flash messages -->
            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Livewire v3 feature: Error messages -->
            @if (session()->has('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>

    <!-- Handle session toast messages -->
    @if (session()->has('toast_message'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast('{{ session('toast_message') }}', '{{ session('toast_type', 'success') }}');
            });
        </script>
    @endif

    <!-- Handle Livewire toast events -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('show-toast', (event) => {
                showToast(event.message, event.type);
            });
            
            // Handle redirect events with proper error handling
            Livewire.on('redirect', (event) => {
                try {
                    // Show toast first, then redirect after a short delay
                    setTimeout(() => {
                        window.location.href = event.url;
                    }, 1500); // 1.5 seconds delay to show toast
                } catch (error) {
                    console.error('Redirect error:', error);
                    // Fallback redirect
                    window.location.href = event.url;
                }
            });
        });
    </script>

    <!-- Livewire v3 feature: Livewire scripts -->
    @livewireScripts
</body>
</html> 