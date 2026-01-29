<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Bibliothèque Municipale</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /* Inclusion de votre CSS Tailwind compilé ici si nécessaire */
            </style>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            Mon Compte
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                            Connexion
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                Créer un compte
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
                <div class="text-[13px] leading-[20px] flex-1 p-6 pb-12 lg:p-20 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-bl-lg rounded-br-lg lg:rounded-tl-lg lg:rounded-br-none">
                    <h1 class="mb-2 text-2xl font-semibold">Bibliothèque Municipale</h1>
                    <p class="mb-6 text-[#706f6c] dark:text-[#A1A09A]">
                        Bienvenue sur votre portail de lecture. Recherchez des ouvrages, gérez vos emprunts et découvrez nos dernières nouveautés.
                    </p>

                    <ul class="flex flex-col mb-8 gap-4 text-sm">
                        <li class="flex items-center gap-3">
                            <span class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded">📚</span>
                            <span>Consulter le catalogue de livres</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="p-2 bg-green-50 dark:bg-green-900/20 rounded">🕒</span>
                            <span>Suivre vos emprunts en temps réel</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="p-2 bg-amber-50 dark:bg-amber-900/20 rounded">📍</span>
                            <span>Informations pratiques et horaires</span>
                        </li>
                    </ul>

                    <div class="flex gap-4">
                        <a href="/books" class="bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1c1c1a] px-6 py-2 rounded font-medium hover:opacity-90 transition-all">
                            Voir les livres
                        </a>
                    </div>
                </div>

                <div class="relative overflow-hidden bg-[#fdfdfc] dark:bg-[#1b1b18] border-[#19140035] dark:border-[#3e3e3a] border-t border-l border-r lg:border-t lg:border-r lg:border-b lg:border-l-0 rounded-t-lg lg:rounded-t-none lg:rounded-r-lg flex-1 shadow-sm">
                    <div class="p-8 lg:p-12 flex flex-col justify-center h-full">
                        <h2 class="font-medium mb-4">Actualités</h2>
                        <div class="space-y-4 text-[#706f6c] dark:text-[#A1A09A]">
                            <p class="border-l-2 border-[#dbdbd7] pl-4">Arrivage de 50 nouveaux romans ce mois-ci !</p>
                            <p class="border-l-2 border-[#dbdbd7] pl-4">Rencontre avec un auteur local samedi prochain.</p>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <footer class="py-6 text-sm text-[#706f6c] dark:text-[#A1A09A]">
            © {{ date('Y') }} Bibliothèque Municipale - Système de Gestion Laravel
        </footer>
    </body>
</html>