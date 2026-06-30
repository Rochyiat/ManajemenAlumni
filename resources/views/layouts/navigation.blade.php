<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @auth
                    @if(Auth::user()->hasAnyRole(['Administrator', 'Operator']))
                        <div class="relative" x-data="{ openM: false }" @click.away="openM = false" @keydown.escape.window="openM = false">
                            <button @click="openM = !openM" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 focus:outline-none focus:text-gray-700 dark:focus:text-gray-300 focus:border-gray-300 dark:focus:border-gray-600 transition duration-150 ease-in-out">
                                {{ __('Master Data') }}
                                <svg class="ms-1 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="openM" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0"
                                style="display: none;">
                                <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-700">
                                    @can('view departments')
                                        <a href="{{ route('departments.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                            {{ __('Departments') }}
                                        </a>
                                    @endcan
                                    @can('view graduation years')
                                        <a href="{{ route('graduation-years.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                            {{ __('Graduation Years') }}
                                        </a>
                                    @endcan
                                    @can('view classes')
                                        <a href="{{ route('classes.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                            {{ __('Classes') }}
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>

                        @can('view alumni')
                            <x-nav-link :href="route('alumni-management.index')" :active="request()->routeIs('alumni-management.*')">
                                {{ __('Alumni Management') }}
                            </x-nav-link>
                        @endcan
                    @endif

                    @if(Auth::user()->hasAnyRole(['Administrator', 'Operator']))
                        @can('manage tracer study')
                            <x-nav-link :href="route('tracer-study-admin.index')" :active="request()->routeIs('tracer-study-admin.*')">
                                {{ __('Tracer Study') }}
                            </x-nav-link>
                        @endcan

                        @can('view jobs')
                            <x-nav-link :href="route('jobs.index')" :active="request()->routeIs('jobs.*')">
                                {{ __('Career Portal') }}
                            </x-nav-link>
                        @endcan

                        @can('view news')
                            <x-nav-link :href="route('news.index')" :active="request()->routeIs('news.*')">
                                {{ __('News') }}
                            </x-nav-link>
                        @endcan

                        @can('view achievements')
                            <x-nav-link :href="route('achievements.index')" :active="request()->routeIs('achievements.*')">
                                {{ __('Alumni Achievements') }}
                            </x-nav-link>
                            <x-nav-link :href="route('achievement-reviews.index')" :active="request()->routeIs('achievement-reviews.*')">
                                {{ __('Review Panel') }}
                            </x-nav-link>
                        @endcan

                        <div class="relative" x-data="{ openL: false }" @click.away="openL = false" @keydown.escape.window="openL = false">
                            <button @click="openL = !openL" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 focus:outline-none focus:text-gray-700 dark:focus:text-gray-300 focus:border-gray-300 dark:focus:border-gray-600 transition duration-150 ease-in-out">
                                {{ __('Online Legalization') }}
                                <svg class="ms-1 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="openL" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0"
                                style="display: none;">
                                <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-700">
                                    <a href="{{ route('legalization-workflow.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        {{ __('Pending Review') }}
                                    </a>
                                    <a href="{{ route('legalization-workflow.processing') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        {{ __('Processing Queue') }}
                                    </a>
                                    <a href="{{ route('admin-legalizations.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                        {{ __('All Requests') }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if(Auth::user()->hasRole('Administrator'))
                            <x-nav-link :href="route('admin.statistics.index')" :active="request()->routeIs('admin.statistics.*')">
                                {{ __('Statistics') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                                {{ __('Reports') }}
                            </x-nav-link>
                        @elseif(Auth::user()->hasRole('Operator'))
                            <x-nav-link :href="route('operator.statistics.index')" :active="request()->routeIs('operator.statistics.*')">
                                {{ __('Statistics') }}
                            </x-nav-link>
                            <x-nav-link :href="route('operator.reports.index')" :active="request()->routeIs('operator.reports.*')">
                                {{ __('Reports') }}
                            </x-nav-link>
                        @endif
                    @endif

                    @if(Auth::user()->hasRole('Kepala Sekolah'))
                        <x-nav-link :href="route('principal.statistics.index')" :active="request()->routeIs('principal.statistics.*')">
                            {{ __('Executive Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('principal.reports.index')" :active="request()->routeIs('principal.reports.*')">
                            {{ __('Reports') }}
                        </x-nav-link>
                        <x-nav-link :href="route('public-jobs.index')" :active="request()->routeIs('public-jobs.*')">
                            {{ __('Career Portal') }}
                        </x-nav-link>
                        @can('view news')
                            <x-nav-link :href="route('public-news.index')" :active="request()->routeIs('public-news.*')">
                                {{ __('News') }}
                            </x-nav-link>
                        @endcan
                        <x-nav-link :href="route('public-achievements.index')" :active="request()->routeIs('public-achievements.*')">
                            {{ __('Alumni Achievements') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->hasRole('Alumni'))
                        <x-nav-link :href="route('alumni-profile.index')" :active="request()->routeIs('alumni-profile.*')">
                            {{ __('My Profile') }}
                        </x-nav-link>
                        <x-nav-link :href="route('tracer-study.index')" :active="request()->routeIs('tracer-study.*')">
                            {{ __('Tracer Study') }}
                        </x-nav-link>
                        <x-nav-link :href="route('public-jobs.index')" :active="request()->routeIs('public-jobs.*')">
                            {{ __('Career Portal') }}
                        </x-nav-link>
                        @can('view news')
                            <x-nav-link :href="route('public-news.index')" :active="request()->routeIs('public-news.*')">
                                {{ __('News') }}
                            </x-nav-link>
                        @endcan
                        <x-nav-link :href="route('my-achievements.index')" :active="request()->routeIs('my-achievements.*')">
                            {{ __('My Achievements') }}
                        </x-nav-link>
                        <x-nav-link :href="route('public-achievements.index')" :active="request()->routeIs('public-achievements.*')">
                            {{ __('All Achievements') }}
                        </x-nav-link>
                        <x-nav-link :href="route('my-legalizations.index')" :active="request()->routeIs('my-legalizations.*')">
                            {{ __('Online Legalization') }}
                        </x-nav-link>
                        <x-nav-link :href="route('alumni.statistics.index')" :active="request()->routeIs('alumni.statistics.*')">
                            {{ __('My Statistics') }}
                        </x-nav-link>
                        <x-nav-link :href="route('alumni.reports.index')" :active="request()->routeIs('alumni.reports.*')">
                            {{ __('My Reports') }}
                        </x-nav-link>
                    @endif
                    @endauth
                </div>
            </div>

            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-400">
                            {{ implode(', ', Auth::user()->getRoleNames()->toArray()) }}
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Settings') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @auth
            @if(Auth::user()->hasAnyRole(['Administrator', 'Operator']))
                @can('view departments')
                    <x-responsive-nav-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                        {{ __('Departments') }}
                    </x-responsive-nav-link>
                @endcan
                @can('view graduation years')
                    <x-responsive-nav-link :href="route('graduation-years.index')" :active="request()->routeIs('graduation-years.*')">
                        {{ __('Graduation Years') }}
                    </x-responsive-nav-link>
                @endcan
                @can('view classes')
                    <x-responsive-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                        {{ __('Classes') }}
                    </x-responsive-nav-link>
                @endcan
                @can('view alumni')
                    <x-responsive-nav-link :href="route('alumni-management.index')" :active="request()->routeIs('alumni-management.*')">
                        {{ __('Alumni Management') }}
                    </x-responsive-nav-link>
                @endcan
                @can('manage tracer study')
                    <x-responsive-nav-link :href="route('tracer-study-admin.index')" :active="request()->routeIs('tracer-study-admin.*')">
                        {{ __('Tracer Study') }}
                    </x-responsive-nav-link>
                @endcan
                @can('view jobs')
                    <x-responsive-nav-link :href="route('jobs.index')" :active="request()->routeIs('jobs.*')">
                        {{ __('Career Portal') }}
                    </x-responsive-nav-link>
                @endcan
                @can('view news')
                    <x-responsive-nav-link :href="route('news.index')" :active="request()->routeIs('news.*')">
                        {{ __('News') }}
                    </x-responsive-nav-link>
                @endcan
                @can('view achievements')
                    <x-responsive-nav-link :href="route('achievements.index')" :active="request()->routeIs('achievements.*')">
                        {{ __('Alumni Achievements') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('achievement-reviews.index')" :active="request()->routeIs('achievement-reviews.*')">
                        {{ __('Review Panel') }}
                    </x-responsive-nav-link>
                @endcan
                <x-responsive-nav-link :href="route('legalization-workflow.index')" :active="request()->routeIs('legalization-workflow.*')">
                    {{ __('Legalization - Pending Review') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('legalization-workflow.processing')" :active="request()->routeIs('legalization-workflow.processing')">
                    {{ __('Legalization - Processing Queue') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin-legalizations.index')" :active="request()->routeIs('admin-legalizations.*')">
                    {{ __('Legalization - All Requests') }}
                </x-responsive-nav-link>
                @if(Auth::user()->hasRole('Administrator'))
                    <x-responsive-nav-link :href="route('admin.statistics.index')" :active="request()->routeIs('admin.statistics.*')">
                        {{ __('Statistics') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                        {{ __('Reports') }}
                    </x-responsive-nav-link>
                @elseif(Auth::user()->hasRole('Operator'))
                    <x-responsive-nav-link :href="route('operator.statistics.index')" :active="request()->routeIs('operator.statistics.*')">
                        {{ __('Statistics') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('operator.reports.index')" :active="request()->routeIs('operator.reports.*')">
                        {{ __('Reports') }}
                    </x-responsive-nav-link>
                @endif
            @endif

            @if(Auth::user()->hasRole('Kepala Sekolah'))
                <x-responsive-nav-link :href="route('principal.statistics.index')" :active="request()->routeIs('principal.statistics.*')">
                    {{ __('Executive Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('principal.reports.index')" :active="request()->routeIs('principal.reports.*')">
                    {{ __('Reports') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('public-jobs.index')" :active="request()->routeIs('public-jobs.*')">
                    {{ __('Career Portal') }}
                </x-responsive-nav-link>
                @can('view news')
                    <x-responsive-nav-link :href="route('public-news.index')" :active="request()->routeIs('public-news.*')">
                        {{ __('News') }}
                    </x-responsive-nav-link>
                @endcan
                <x-responsive-nav-link :href="route('public-achievements.index')" :active="request()->routeIs('public-achievements.*')">
                    {{ __('Alumni Achievements') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->hasRole('Alumni'))
                <x-responsive-nav-link :href="route('alumni-profile.index')" :active="request()->routeIs('alumni-profile.*')">
                    {{ __('My Profile') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tracer-study.index')" :active="request()->routeIs('tracer-study.*')">
                    {{ __('Tracer Study') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('public-jobs.index')" :active="request()->routeIs('public-jobs.*')">
                    {{ __('Career Portal') }}
                </x-responsive-nav-link>
                @can('view news')
                    <x-responsive-nav-link :href="route('public-news.index')" :active="request()->routeIs('public-news.*')">
                        {{ __('News') }}
                    </x-responsive-nav-link>
                @endcan
                <x-responsive-nav-link :href="route('my-achievements.index')" :active="request()->routeIs('my-achievements.*')">
                    {{ __('My Achievements') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('public-achievements.index')" :active="request()->routeIs('public-achievements.*')">
                    {{ __('All Achievements') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('my-legalizations.index')" :active="request()->routeIs('my-legalizations.*')">
                    {{ __('Online Legalization') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('alumni.statistics.index')" :active="request()->routeIs('alumni.statistics.*')">
                    {{ __('My Statistics') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('alumni.reports.index')" :active="request()->routeIs('alumni.reports.*')">
                    {{ __('My Reports') }}
                </x-responsive-nav-link>
            @endif
            @endauth
        </div>

        @auth
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Settings') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>
