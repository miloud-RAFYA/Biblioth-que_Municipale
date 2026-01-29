<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier l\'ouvrage : ') }} <span class="text-indigo-600">{{ $book->title }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('books.update', $book->id) }}" method="POST" class="bg-white dark:bg-gray-800 p-8 shadow-sm rounded-lg border border-gray-100 dark:border-gray-700">
                @csrf
                @method('PUT') {{-- Très important pour la route update --}}

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <x-input-label for="title" :value="__('Titre du livre')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" 
                            :value="old('title', $book->title)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div>
                        <x-input-label for="author" :value="__('Auteur')" />
                        <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" 
                            :value="old('author', $book->author)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('author')" />
                    </div>

                    <div>
                        <x-input-label for="category" :value="__('Catégorie')" />
                        <select name="category" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="fiction" {{ old('category', $book->category) == 'fiction' ? 'selected' : '' }}>Fiction</option>
                            <option value="science" {{ old('category', $book->category) == 'science' ? 'selected' : '' }}>Sciences</option>
                            <option value="history" {{ old('category', $book->category) == 'history' ? 'selected' : '' }}>Histoire</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category')" />
                    </div>

                    <div class="flex items-center justify-end mt-4 gap-4">
                        <a href="{{ route('books.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                            {{ __('Annuler') }}
                        </a>
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-200 dark:shadow-none">
                            <i class="fa-solid fa-arrows-rotate mr-2"></i> {{ __('Mettre à jour') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>