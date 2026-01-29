<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Ma Bibliothèque') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <div class="min-h-screen flex flex-col">
            
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow-md border-b border-indigo-100 dark:border-gray-700 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-indigo-50 dark:bg-gray-700 rounded-full opacity-50"></div>
                    
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 relative z-10">
                        <div class="flex items-center justify-between">
                            
                            <div class="flex items-center group">
                                <div class="p-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-lg group-hover:scale-105 transition-transform duration-300">
                                    <i class="fa-solid fa-book-open-reader text-white text-2xl"></i>
                                </div>
                                
                                <div class="ml-4">
                                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                                        {{ $header }}
                                    </h1>
                                    <div class="flex items-center text-xs text-indigo-500 dark:text-indigo-400 font-medium uppercase tracking-widest">
                                        <i class="fa-solid fa-landmark-flag mr-1"></i>
                                        Bibliothèque Municipale
                                    </div>
                                </div>
                            </div>

                            <div class="hidden md:block">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 border border-green-200 dark:border-green-700 shadow-sm">
                                    <span class="w-2 h-2 mr-2 bg-green-500 rounded-full animate-pulse"></span>
                                    Gestionnaire Actif
                                </span>
                            </div>

                        </div>
                    </div>
                </header>
            @endisset

            <main class="flex-grow">
                <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>

            <footer class="bg-white dark:bg-gray-800 py-6 border-t border-gray-200 dark:border-gray-700">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                        <div class="flex items-center mb-4 md:mb-0">
                            <i class="fa-solid fa-shield-halved text-indigo-500 mr-2"></i>
                            <span>&copy; {{ date('Y') }} - Panel d'Administration Municipal</span>
                        </div>
                        <div class="flex space-x-6 italic">
                            <span>Version 1.0.4 (Docker stable)</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>