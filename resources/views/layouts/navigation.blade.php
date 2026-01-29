<div class="shrink-0 flex items-center">
    <a href="{{ route('dashboard') }}" class="flex items-center group">
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-2 rounded-lg shadow-md group-hover:rotate-12 transition-transform duration-300">
            <i class="fa-solid fa-book-open text-white text-xl"></i>
        </div>
        
        <span class="ml-3 font-bold text-gray-800 dark:text-gray-200 hidden md:block tracking-tight">
            BIBLIO<span class="text-indigo-600">TECH</span>
        </span>
    </a>
</div>

<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        <i class="fa-solid fa-house mr-2 text-sm"></i> {{ __('Tableau de bord') }}
    </x-nav-link>

    <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')">
        <i class="fa-solid fa-book mr-2 text-sm"></i> {{ __('Livres') }}
    </x-nav-link>

    <x-nav-link :href="route('members.index')" :active="request()->routeIs('members.*')">
        <i class="fa-solid fa-users mr-2 text-sm"></i> {{ __('Adhérents') }}
    </x-nav-link>

    <x-nav-link :href="route('loans.index')" :active="request()->routeIs('loans.*')">
        <i class="fa-solid fa-hand-holding-heart mr-2 text-sm"></i> {{ __('Emprunts') }}
    </x-nav-link>
</div>