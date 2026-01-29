<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestion des Emprunts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Flux des Livres</h3>
                    <a href="{{ route('loans.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        <i class="fa-solid fa-hand-holding-hand mr-2"></i> Nouvel Emprunt
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b dark:border-gray-700 text-gray-400 text-xs uppercase">
                            <th class="py-3 px-4">Membre</th>
                            <th class="py-3 px-4">Livre Emprunté</th>
                            <th class="py-3 px-4">Date Sortie</th>
                            <th class="py-3 px-4">Statut</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-gray-700">
                        @forelse($loans as $loan)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="py-4 px-4 font-medium">{{ $loan->member->name }}</td>
                                <td class="py-4 px-4 italic text-indigo-600">{{ $loan->book->title }}</td>
                                <td class="py-4 px-4 text-sm">{{ $loan->created_at->format('d/m/Y') }}</td>
                                <td class="py-4 px-4">
                                    @if($loan->returned_at)
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Rendu</span>
                                    @else
                                        <span class="px-2 py-1 text-xs bg-amber-100 text-amber-800 rounded-full animate-pulse">En cours</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    @if(!$loan->returned_at)
                                        <form action="{{ route('loans.return', $loan->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-indigo-500 hover:underline text-sm font-bold">
                                                <i class="fa-solid fa-arrow-rotate-left"></i> Marquer comme rendu
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm italic text-xs">Le {{ $loan->returned_at->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-500 italic">Aucun emprunt enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>