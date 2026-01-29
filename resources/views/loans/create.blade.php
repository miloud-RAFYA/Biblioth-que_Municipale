<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Enregistrer un Emprunt') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-8 shadow-sm rounded-xl border dark:border-gray-700">
                
                <form action="{{ route('loans.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 gap-8">
                        <div>
                            <x-input-label for="member_id" :value="__('Sélectionner l\'Adhérent')" />
                            <select name="member_id" id="member_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500" required>
                                <option value="">-- Choisir un membre --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('member_id')" />
                        </div>

                        <div>
                            <x-input-label for="book_id" :value="__('Choisir le Livre')" />
                            <select name="book_id" id="book_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500" required>
                                <option value="">-- Choisir un ouvrage disponible --</option>
                                @foreach($books as $book)
                                    {{-- Idéalement filtrer seulement les livres non empruntés dans le controller --}}
                                    <option value="{{ $book->id }}">{{ $book->title }} ({{ $book->author }})</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('book_id')" />
                        </div>

                        <div class="bg-indigo-50 dark:bg-indigo-900/20 p-4 rounded-lg flex items-start">
                            <i class="fa-solid fa-circle-info text-indigo-500 mt-1 mr-3"></i>
                            <p class="text-sm text-indigo-700 dark:text-indigo-300">
                                La date d'emprunt sera automatiquement fixée à aujourd'hui. Le membre est responsable de l'ouvrage jusqu'à son retour.
                            </p>
                        </div>

                        <div class="flex justify-end items-center gap-4">
                            <a href="{{ route('loans.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
                            <x-primary-button class="bg-indigo-600">
                                <i class="fa-solid fa-check-double mr-2"></i> Confirmer l'Emprunt
                            </x-primary-button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>