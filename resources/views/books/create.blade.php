<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Ajouter un nouvel ouvrage</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('books.store') }}" method="POST" class="bg-white dark:bg-gray-800 p-8 shadow-sm rounded-lg">
                @csrf
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <x-input-label for="title" :value="__('Titre du livre')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="author" :value="__('Auteur')" />
                        <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="category" :value="__('Catégorie')" />
                        <select name="category" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm">
                            <option value="fiction">Fiction</option>
                            <option value="science">Sciences</option>
                            <option value="history">Histoire</option>
                        </select>
                    </div>
                    <div class="flex justify-end mt-4">
                        <x-primary-button>Enregistrer le livre</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>