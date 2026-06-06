<nav x-data="{ open: false }" class="bg-[#110d26] border-b border-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <div class="flex items-center space-x-8">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="font-bold text-xl tracking-wider text-white">
                        <span class="text-white">EDU</span><span class="text-[#8b5cf6]">CONNECT</span>
                    </a>
                </div>

                <div class="hidden space-x-6 sm:flex sm:items-center">
                    <a href="{{ route('admin.ecoles.index') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-1">
                        📁 Universités
                    </a>
                    <a href="{{ route('admin.filieres.index') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-1">
                        📖 Filières
                    </a>
                    <a href="{{ route('admin.candidatures.index') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-1">
                        📄 Suivi Candidatures
                    </a>
                    <a href="{{ route('admin.annonces.index') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-1">
                        📢 Annonces
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-1">
                        💬 Messages
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-medium rounded-full text-white bg-[#8b5cf6] hover:bg-[#7c3aed] focus:outline-none transition ease-in-out duration-150 shadow-md cursor-pointer">
                            <span class="mr-2">👤</span>
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-gray-700 hover:bg-purple-50 flex items-center gap-2">
                            <span>🎛️</span> {{ __('Profile') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('admin.dashboard')" class="text-gray-700 hover:bg-purple-50 flex items-center gap-2">
                            <span>📊</span> {{ __('Dashboard') }}
                        </x-dropdown-link>

                        <hr class="border-gray-100 my-1">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" class="text-red-600 hover:bg-red-50 flex items-center gap-2"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                <span>🚪</span> {{ __('Déconnexion') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#1a153a]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('admin.ecoles.index')" class="text-white">Universités</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.filieres.index')" class="text-white">Filières</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.candidatures.index')" class="text-white">Suivi Candidatures</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.annonces.index')" class="text-white">Annonces</x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-700">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="text-red-400"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Déconnexion
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>