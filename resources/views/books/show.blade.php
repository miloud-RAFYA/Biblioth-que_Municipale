<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Détails du Livre') }}
            </h2>
            <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                &larr; Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Titre du livre</h3>
                                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $book->title }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Auteur</h3>
                                <p class="mt-1 text-lg text-gray-700 dark:text-gray-300 font-semibold">{{ $book->author }}</p>
                            </div>

                            <div class="flex space-x-8">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Catégorie</h3>
                                    <span class="mt-1 inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                                        {{ $book->category }}
                                    </span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date de publication</h3>
                                    <p class="mt-1 text-gray-700 dark:text-gray-300">
                                        {{ $book->date_puplie ? \Carbon\Carbon::parse($book->date_puplie)->format('d/m/Y') : 'Non renseignée' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg border border-gray-200 dark:border-gray-600">
                            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">Actions de gestion</h3>
                            
                            <div class="flex flex-col space-y-3">
                                <a href="{{ route('books.edit', $book->id) }}" class="inline-flex justify-center items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-white hover:bg-yellow-600 transition">
                                    Modifier les informations
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Supprimer ce livre ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-white hover:bg-red-700 transition">
                                        Supprimer du catalogue
                                    </button>
                                </form>
                            </div>

                            @if($book->deleted_at)
                                <div class="mt-4 p-3 bg-orange-100 text-orange-800 rounded-md text-sm border border-orange-200">
                                    <strong>Note :</strong> Ce livre est actuellement archivé (Soft Deleted).
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-400 italic">
                        Ajouté le : {{ $book->created_at->format('d/m/Y à H:i') }} | Dernière modification : {{ $book->updated_at->format('d/m/Y à H:i') }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>