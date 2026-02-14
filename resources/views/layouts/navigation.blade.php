<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/logo-futami.png') }}" alt="Futami" class="h-8 md:h-10 w-auto">
                        <div class="h-7 w-[1px] bg-gray-200 mx-3 md:mx-4"></div>
                        <img src="{{ asset('images/logo-bbqshe.png') }}" alt="BBQSHE" class="h-8 md:h-10 w-auto">
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="font-bold uppercase text-[11px]">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('feed')" :active="request()->routeIs('feed')" class="font-bold uppercase text-[11px]">
                        {{ __('Feed Laporan') }}
                    </x-nav-link>

                    {{-- MENU KOTAK SARAN - KHUSUS EMPLOYEE --}}
                    @if(Auth::user()->role === 'employee')
                        <x-nav-link :href="route('suggestions.index')" :active="request()->routeIs('suggestions.index')" class="font-bold uppercase text-[11px] text-indigo-600 border-indigo-500">
                             <i class="fas fa-lightbulb mr-1"></i> {{ __('Kotak Saran') }}
                        </x-nav-link>
                    @endif

                    {{-- MENU REKAP SARAN - KHUSUS HRGS --}}
                    @if(Auth::user()->role === 'department' && Auth::user()->name === 'PIC HRGS')
                        <x-nav-link :href="route('suggestions.admin')" :active="request()->routeIs('suggestions.admin')" class="font-bold uppercase text-[11px] text-orange-600 border-orange-500">
                            <i class="fas fa-inbox mr-1"></i> {{ __('Saran Masuk') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->nik === '000' || Auth::user()->role === 'department')
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.index')" class="font-bold uppercase text-[11px] text-red-600 border-red-500 hover:text-red-700 transition">
                            <i class="fas fa-tasks mr-1"></i> {{ __('Manajemen Laporan') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->nik === '000')
                        <x-nav-link :href="route('admin.users.import.index')" :active="request()->routeIs('admin.users.import.index')" class="font-bold uppercase text-[11px] text-green-600 border-green-500 hover:text-green-700 transition">
                            <i class="fas fa-file-excel mr-1"></i> {{ __('Import Karyawan') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex flex-col text-right mr-3">
                                <span class="font-black text-slate-800 text-xs uppercase leading-none">{{ Auth::user()->name }}</span>
                                <span class="text-[9px] text-blue-600 font-bold uppercase mt-1">{{ Auth::user()->points ?? 0 }} Points</span>
                            </div>
                            <div class="ms-1 text-slate-400">
                                <i class="fas fa-chevron-down text-[10px]"></i>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fas fa-user-circle mr-2 text-slate-400"></i> {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="text-red-600 font-bold">
                                <i class="fas fa-sign-out-alt mr-2"></i> {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- RESPONSIVE MENU (MOBILE) --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-50 border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('feed')" :active="request()->routeIs('feed')">
                {{ __('Feed Laporan') }}
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'employee')
                <x-responsive-nav-link :href="route('suggestions.index')" :active="request()->routeIs('suggestions.index')" class="text-indigo-600 font-bold">
                    {{ __('Kotak Saran') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'department' && Auth::user()->name === 'PIC HRGS')
                <x-responsive-nav-link :href="route('suggestions.admin')" :active="request()->routeIs('suggestions.admin')" class="text-orange-600 font-bold">
                    {{ __('Saran Masuk (HRGS)') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->nik === '000' || Auth::user()->role === 'department')
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.index')" class="text-red-600 font-bold uppercase text-xs">
                    {{ __('Manajemen Laporan') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->nik === '000')
                <x-responsive-nav-link :href="route('admin.users.import.index')" :active="request()->routeIs('admin.users.import.index')" class="text-green-600 font-bold uppercase text-xs">
                    {{ __('Import Karyawan') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 flex justify-between items-center">
                <div>
                    <div class="font-black text-sm text-gray-800 uppercase">{{ Auth::user()->name }}</div>
                    <div class="font-bold text-[10px] text-gray-500 uppercase">{{ Auth::user()->email }}</div>
                </div>
                <div class="bg-blue-600 text-white text-[10px] px-3 py-1 rounded-full font-black">
                    {{ Auth::user()->points ?? 0 }} PTS
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="text-red-600">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>