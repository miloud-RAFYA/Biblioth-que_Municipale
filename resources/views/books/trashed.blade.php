<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">🗑️ Livres Archivés (Soft Deletes)</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b dark:border-gray-700">
                            <th class="p-3">Titre</th>
                            <th class="p-3">Supprimé le</th>
                            <th class="p-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                        <tr class="border-b dark:border-gray-700">
                            <td class="p-3">{{ $book->title }}</td>
                            <td class="p-3">{{ $book->deleted_at->format('d/m/Y') }}</td>
                            <td class="p-3 text-right">
                                <form action="{{ route('books.restore', $book->id) }}" method="POST">
                                    @csrf
                                    <button class="text-green-500 font-bold hover:underline">Restaurer</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="p-4 text-center">Aucun livre dans la corbeille.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>