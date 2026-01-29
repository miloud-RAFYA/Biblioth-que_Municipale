<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mon Espace Adhérent') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("Ravi de vous revoir,") }} <strong>{{ Auth::user()->name }}</strong> ! 📚
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Mes Emprunts</h3>
                    <p class="text-3xl font-bold mt-2 dark:text-white">0</p>
                    <p class="text-sm text-gray-500 mt-1">Livres à rendre</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Mes Réservations</h3>
                    <p class="text-3xl font-bold mt-2 dark:text-white">0</p>
                    <p class="text-sm text-gray-500 mt-1">En attente de disponibilité</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border-l-4 border-green-500">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Nouveautés</h3>
                    <p class="text-sm text-gray-500 mt-2">Découvrez les derniers ouvrages arrivés cette semaine.</p>
                    <a href="/books" class="text-green-600 hover:underline text-sm font-semibold mt-4 block">Explorer le catalogue →</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>