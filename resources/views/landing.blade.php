<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="School Alumni Management Information System - Connect, grow, and celebrate alumni achievements.">

        <title>{{ config('app.name', 'SIM Alumni') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .hero-gradient {
                background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1e3a5f 100%);
            }
            .stat-card:hover {
                transform: translateY(-4px);
            }
            .achievement-card:hover, .news-card:hover {
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50">
        {{-- Navigation --}}
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/" class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-gray-800">{{ config('app.name', 'SIM Alumni') }}</span>
                        </a>
                    </div>

                    <div class="hidden sm:flex sm:items-center sm:space-x-4">
                        <a href="#features" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Features</a>
                        <a href="#achievements" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Achievements</a>
                        <a href="#news" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">News</a>

                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                Log In
                            </a>
                        @endauth
                    </div>

                    <div class="flex items-center sm:hidden">
                        <button x-data="{ open: false }" @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div x-data="{ open: false }" :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden">
                <div class="pt-2 pb-3 space-y-1 px-4">
                    <a href="#features" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">Features</a>
                    <a href="#achievements" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">Achievements</a>
                    <a href="#news" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">News</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-base font-medium text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-md">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 text-base font-medium text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-md">Log In</a>
                    @endauth
                </div>
            </div>
        </nav>

        {{-- Hero Section --}}
        <section class="hero-gradient text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
                <div class="text-center">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight mb-6">
                        School Alumni
                        <span class="text-indigo-300">Management</span>
                        Information System
                    </h1>
                    <p class="text-lg sm:text-xl text-indigo-100 max-w-3xl mx-auto mb-10">
                        Connect with fellow alumni, track career progress, celebrate achievements, and stay updated with the latest school news. Building a stronger alumni community together.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-3 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-indigo-50 transition shadow-lg">
                                Go to Dashboard
                                <svg class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-indigo-50 transition shadow-lg">
                                Log In
                                <svg class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="h-16 bg-gradient-to-b from-indigo-600/20 to-transparent"></div>
        </section>

        {{-- Stats Section --}}
        <section class="py-12 bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-extrabold text-indigo-600">{{ number_format($stats['total_alumni']) }}</div>
                        <div class="mt-1 text-sm font-medium text-gray-500">Alumni Members</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-extrabold text-green-600">{{ number_format($stats['total_achievements']) }}</div>
                        <div class="mt-1 text-sm font-medium text-gray-500">Achievements</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-extrabold text-purple-600">{{ number_format($stats['featured_achievements']) }}</div>
                        <div class="mt-1 text-sm font-medium text-gray-500">Featured Stories</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-extrabold text-amber-600">{{ number_format($stats['total_news']) }}</div>
                        <div class="mt-1 text-sm font-medium text-gray-500">News Articles</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features Section --}}
        <section id="features" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Everything You Need</h2>
                    <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">A comprehensive platform designed to strengthen the bond between the school and its alumni.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-xl p-8 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Alumni Network</h3>
                        <p class="text-gray-600">Connect with fellow alumni from different graduation years. Build professional relationships and stay in touch with your school community.</p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Career Portal</h3>
                        <p class="text-gray-600">Explore job opportunities posted by alumni and partner companies. Find your next career move or hire talented alumni for your organization.</p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Alumni Achievements</h3>
                        <p class="text-gray-600">Celebrate the accomplishments of our alumni. From academic excellence to professional success, discover inspiring stories from our community.</p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Latest News</h3>
                        <p class="text-gray-600">Stay updated with the latest school news, events, and announcements. Never miss important updates from your alma mater.</p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Tracer Study</h3>
                        <p class="text-gray-600">Track career paths and outcomes of our graduates. Help the school improve its programs by sharing your post-graduation experience.</p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Document Services</h3>
                        <p class="text-gray-600">Request and manage official school documents digitally. Streamlined legalization process for diplomas and transcripts.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Featured Achievements Section --}}
        @if($featuredAchievements->isNotEmpty())
        <section id="achievements" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-end mb-12">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Featured Achievements</h2>
                        <p class="mt-3 text-lg text-gray-600">Celebrating the outstanding accomplishments of our alumni community.</p>
                    </div>
                    <a href="{{ route('public-achievements.index') }}" class="hidden sm:inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold transition">
                        View All
                        <svg class="ml-1 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredAchievements as $item)
                        <a href="{{ route('public-achievements.show', $item->slug) }}" class="group block">
                            <div class="achievement-card bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 h-full">
                                <div class="h-48 bg-gray-200 overflow-hidden">
                                    @if($item->photo)
                                        <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100">
                                            <svg class="h-16 w-16 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-5">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $item->type_badge }}">{{ $item->type_label }}</span>
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $item->level_badge }}">{{ $item->level_label }}</span>
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Featured</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition">{{ $item->title }}</h3>
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <span>{{ $item->alumni?->full_name ?? 'Unknown' }}</span>
                                        <span>{{ $item->year ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8 text-center sm:hidden">
                    <a href="{{ route('public-achievements.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                        View All Achievements
                    </a>
                </div>
            </div>
        </section>
        @endif

        {{-- Latest News Section --}}
        @if($latestNews->isNotEmpty())
        <section id="news" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-end mb-12">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Latest News</h2>
                        <p class="mt-3 text-lg text-gray-600">Stay informed with the latest updates from our school and alumni community.</p>
                    </div>
                    <a href="{{ route('public-news.index') }}" class="hidden sm:inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold transition">
                        View All
                        <svg class="ml-1 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($latestNews as $item)
                        <a href="{{ route('public-news.show', $item->slug) }}" class="group block">
                            <div class="news-card bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 h-full">
                                <div class="h-48 bg-gray-200 overflow-hidden">
                                    @if($item->featured_image)
                                        <img src="{{ $item->featured_image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                            <svg class="h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-5">
                                    <div class="mb-3">
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $item->category_badge }}">{{ $item->category_label }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition">{{ $item->title }}</h3>
                                    @if($item->excerpt)
                                        <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $item->excerpt }}</p>
                                    @endif
                                    <div class="flex items-center justify-between text-xs text-gray-400">
                                        <span>{{ $item->author?->name ?? 'Unknown' }}</span>
                                        <span>{{ $item->published_at?->format('M d, Y') ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8 text-center sm:hidden">
                    <a href="{{ route('public-news.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                        View All News
                    </a>
                </div>
            </div>
        </section>
        @endif

        {{-- CTA Section --}}
        <section class="py-20 hero-gradient text-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl sm:text-4xl font-extrabold mb-6">Ready to Reconnect?</h2>
                <p class="text-lg text-indigo-100 mb-10 max-w-2xl mx-auto">
                    Join our growing alumni community. Stay connected, explore opportunities, and be part of something bigger.
                </p>
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-8 py-4 bg-white text-indigo-700 font-bold rounded-lg text-lg hover:bg-indigo-50 transition shadow-lg">
                        Go to Dashboard
                        <svg class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-8 py-4 bg-white text-indigo-700 font-bold rounded-lg text-lg hover:bg-indigo-50 transition shadow-lg">
                        Log In to Get Started
                        <svg class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                @endauth
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-gray-900 text-gray-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-white">SIM Alumni</span>
                        </div>
                        <p class="text-sm">School Alumni Management Information System. Connecting alumni, celebrating achievements, and building a stronger community.</p>
                    </div>

                    <div>
                        <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('public-news.index') }}" class="hover:text-white transition">News</a></li>
                            <li><a href="{{ route('public-achievements.index') }}" class="hover:text-white transition">Achievements</a></li>
                            <li><a href="{{ route('public-jobs.index') }}" class="hover:text-white transition">Career Portal</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-semibold mb-4">Account</h4>
                        <ul class="space-y-2 text-sm">
                            @auth
                                <li><a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="hover:text-white transition">Log In</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-gray-800 text-center text-sm">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'SIM Alumni') }}. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
