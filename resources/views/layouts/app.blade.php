<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? 'Modern e-commerce management system' }}">
    <meta name="keywords" content="{{ $metaKeywords ?? 'ecommerce, management, products, orders' }}">
    <meta name="author" content="{{ config('app.name', 'Laravel') }}">

    <title>{{ $pageTitle ?? config('app.name', 'Laravel') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
 <!-- ✅ CDN for jQuery and Select2 -->
 

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Livewire v3 feature: Livewire scripts -->
    @livewireStyles

    <!-- Additional Styles -->
    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Header Component -->
        @include('components.header')

        <!-- Main Content Area -->
        <div class="flex flex-1">
            <!-- Sidebar Component -->
            @include('components.sidebar')

            <!-- Main Content -->
            <main class="flex-1 md:ml-64 min-h-screen">
                <!-- Page Container -->
                <div class="min-h-full">
                    <!-- Breadcrumbs -->
                    @if (isset($breadcrumbs))
                        <div class="bg-white border-b border-gray-200 px-6 py-3">
                            <x-breadcrumbs :breadcrumbs="$breadcrumbs" />
                        </div>
                    @endif

                    <!-- Page Header -->
                    @if (isset($pageTitle))
                        <div class="bg-white border-b border-gray-200 px-6 py-4">
                            <x-page-header :title="$pageTitle" :description="$pageDescription ?? null" :actions="$pageActions ?? null" />
                        </div>
                    @endif

                    <!-- Flash Messages -->
                    @if (session()->has('message'))
                        <div class="mx-6 mt-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                            <div class="flex">
                                <svg class="w-5 h-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ session('message') }}
                            </div>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="mx-6 mt-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                            <div class="flex">
                                <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ session('error') }}
                            </div>
                        </div>
                    @endif

                    @if (session()->has('warning'))
                        <div class="mx-6 mt-6 p-4 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-lg">
                            <div class="flex">
                                <svg class="w-5 h-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ session('warning') }}
                            </div>
                        </div>
                    @endif

                    <!-- Main Content Slot -->
                    <div class="p-6">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>

        <!-- Footer Component -->
        @include('components.footer')
    </div>

    <!-- Handle session toast messages -->
    @if (session()->has('toast_message'))
        @include('layouts.toast')
    @endif

    <!-- Handle Livewire toast events -->
    <script>
        document.addEventListener('livewire:init', () => {
            console.log('Livewire initialized, setting up toast listener');
            Livewire.on('show-toast', (event) => {
                console.log('Toast event received:', event[0].message, event[0].type);
                if (typeof window.Toastify === 'function') {
                    let backgroundColor = '#10B981'; // Default green
                    switch (event[0].type) {
                        case 'error':
                            backgroundColor = '#EF4444';
                            break;
                        case 'warning':
                            backgroundColor = '#F59E0B';
                            break;
                        case 'info':
                            backgroundColor = '#3B82F6';
                            break;
                    }
                    window.Toastify({
                        text: event[0].message,
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: backgroundColor,
                        stopOnFocus: true,
                        close: true,
                    }).showToast();
                }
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

        // Set up CSRF token for all AJAX requests - Fixed Axios error
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (token && typeof window.axios !== 'undefined') {
                window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
            }
        });
    </script>

    <!-- Livewire v3 feature: Livewire scripts -->
    @livewireScripts

    <!-- Additional Scripts -->
    @stack('scripts')
</body>

</html>
