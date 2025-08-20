<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <title>CoWork Hub - Votre espace de travail idéal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif

        
        
    </head>
    <body class="bg-[#2a1f1f]/90 font-sans">
        <!-- Navigation -->
       @if (Route::has('login'))
    @auth
    <nav x-data="{ open: false }" class="bg-[#2a1f1f] border-b border-yellow-500">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <x-application-logo class="block h-9 w-auto fill-current text-yellow-400" />
                    <span class="hidden sm:block text-xl font-bold text-white">CoWork Hub</span>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden sm:flex sm:items-center sm:space-x-8">
                <x-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')" class="text-yellow-400 hover:text-yellow-300">
                    {{ __('Home') }}
                </x-nav-link>

                @role('admin|user')
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-yellow-400 hover:text-yellow-300">
                    {{ __('Spaces') }}
                </x-nav-link>
                @endrole

                @role('admin')
                <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-yellow-400 hover:text-yellow-300">
                    {{ __('Management') }}
                </x-nav-link>
                @endrole
            </div>

            <!-- Desktop Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-yellow-500 text-sm font-medium rounded-md text-yellow-300 bg-[#2a1f1f] hover:bg-[#3b2c2c] transition">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ms-1 h-4 w-4 text-yellow-400" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-yellow-500 hover:text-white">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="hover:bg-yellow-500 hover:text-white">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-yellow-400 hover:bg-[#3b2c2c] transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden bg-[#2a1f1f] border-t border-yellow-500">
        <div class="flex flex-col space-y-2 p-4">
            <x-responsive-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Home') }}
            </x-responsive-nav-link>

            @role('admin|user')
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Spaces') }}
            </x-responsive-nav-link>
            @endrole

            @role('admin')
            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Management') }}
            </x-responsive-nav-link>
            @endrole

            <!-- Mobile User Settings -->
            <x-responsive-nav-link :href="route('profile.edit')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Profile') }}
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>

    @else
    <!-- Guest Navbar -->
    <nav class="fixed top-0 w-full bg-[#2a1f1f]/90 backdrop-blur-md shadow-lg z-50 border-b border-[#f59e0b]/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-lg flex items-center justify-center shadow-md">
                        <img src="{{ asset('images/logo.png') }}" alt="">
                    </div>
                    <span class="text-xl font-bold text-white">CoWork Hub</span>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-[#f59e0b] border border-[#f59e0b] rounded-lg hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] text-[#2a1f1f] rounded-lg hover:from-[#fbbf24] hover:to-[#f59e0b] transition">
                        <i class="fas fa-user-plus mr-2"></i>S'inscrire
                    </a>
                </div>
            </div>
        </div>
    </nav>
    @endauth
@endif



        <!-- Hero Section -->
      <section class="relative pt-20 pb-16 overflow-hidden bg-no-repeat bg-center bg-cover"
    style="background-image: url('{{ asset('images/Salle de Réunion.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#2a1f1f] via-[#2a1f1f]/60 to-transparent z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left content -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-6 shadow-sm">
                    <i class="fas fa-star mr-2"></i>Plus de 500 membres satisfaits
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                    Votre espace de
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#f59e0b] to-[#fbbf24]">
                        travail idéal
                    </span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-300 mb-8 max-w-lg mx-auto lg:mx-0">
                    Rejoignez une communauté dynamique de professionnels dans nos espaces de coworking modernes et inspirants.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#spaces" class="group bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] text-[#2a1f1f] px-8 py-4 rounded-xl text-lg font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                        <i class="fas fa-rocket mr-2 group-hover:translate-x-1 transition-transform"></i>
                        Découvrir nos espaces
                    </a>
                    <a href="#pricing" class="border-2 border-[#f59e0b] text-[#f59e0b] px-8 py-4 rounded-xl text-lg font-semibold hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-md">
                        <i class="fas fa-tags mr-2"></i>Voir les tarifs
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-8 mt-12 text-white">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#f59e0b]">500+</div>
                        <div class="text-gray-300">Membres actifs</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#f59e0b]">24/7</div>
                        <div class="text-gray-300">Accès permanent</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#f59e0b]">1Gbps</div>
                        <div class="text-gray-300">WiFi ultra-rapide</div>
                    </div>
                </div>
            </div>

            <!-- Hero image / bubbles -->
            <div class="relative flex flex-col gap-6 items-center sm:flex-row sm:flex-wrap lg:flex-col lg:items-center lg:space-y-6">
                
                <!-- Bubble 1 -->
                <div class="flex flex-col items-center justify-center w-32 h-32 sm:w-40 sm:h-40 rounded-full bg-gradient-to-br from-[#f59e0b]/20 to-[#2a1f1f]/80 backdrop-blur-md border border-[#f59e0b]/40 shadow-xl hover:scale-105 transition-all duration-300">
                    <i class="fas fa-wifi text-[#fbbf24] text-xl sm:text-2xl mb-2"></i>
                    <h3 class="font-semibold text-white">WiFi</h3>
                    <p class="text-sm text-gray-300">1 Gbit/s</p>
                </div>

                <!-- Bubble 2 -->
                <div class="flex flex-col items-center justify-center w-32 h-32 sm:w-40 sm:h-40 rounded-full bg-gradient-to-br from-[#f59e0b]/20 to-[#2a1f1f]/80 backdrop-blur-md border border-[#f59e0b]/40 shadow-xl hover:scale-105 transition-all duration-300">
                    <i class="fas fa-users text-[#fbbf24] text-xl sm:text-2xl mb-2"></i>
                    <h3 class="font-semibold text-white">Communauté</h3>
                    <p class="text-sm text-gray-300">500+ membres</p>
                </div>

                <!-- Bubble 3 -->
                <div class="flex flex-col items-center justify-center w-32 h-32 sm:w-40 sm:h-40 rounded-full bg-gradient-to-br from-[#f59e0b]/20 to-[#2a1f1f]/80 backdrop-blur-md border border-[#f59e0b]/40 shadow-xl hover:scale-105 transition-all duration-300">
                    <i class="fas fa-clock text-[#fbbf24] text-xl sm:text-2xl mb-2"></i>
                    <h3 class="font-semibold text-white">24/7</h3>
                    <p class="text-sm text-gray-300">Accès permanent</p>
                </div>

                <!-- Floating Decorative Circles -->
                <div class="absolute -top-6 -right-8 w-16 h-16 bg-[#fbbf24]/40 rounded-full blur-xl animate-pulse-slow"></div>
                <div class="absolute bottom-0 -left-10 w-24 h-24 bg-[#f59e0b]/30 rounded-full blur-2xl animate-pulse-slow" style="animation-delay: 1s;"></div>
            </div>

        </div>
    </div>
</section>



        <!-- Features Section -->
        <section class="py-20 bg-[#2a1f1ff6] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-4 shadow-sm">
                <i class="fas fa-star mr-2"></i>Pourquoi nous choisir
            </div>
            <h2 class="text-4xl font-bold text-white mb-4">L'expérience CoWork Hub</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Nous offrons bien plus qu'un simple bureau. Découvrez tous les avantages de notre espace de coworking.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Innovation -->
            <div class="group cursor-pointer text-center p-8 rounded-2xl bg-[#3a2f2f] hover:bg-gradient-to-br hover:from-[#f59e0b] hover:to-[#fbbf24] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="w-16 h-16 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-md group-hover:bg-white group-hover:text-[#ffffff] transition-all duration-300">
                    <i class="fas fa-lightbulb text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4 group-hover:text-white text-orange-400">Innovation</h3>
                <p class="text-gray-300 group-hover:text-white/90">Environnement stimulant qui favorise la créativité et l'innovation</p>
            </div>

            <!-- Networking -->
            <div class="group cursor-pointer text-center p-8 rounded-2xl bg-[#3a2f2f] hover:bg-gradient-to-br hover:from-[#f59e0b] hover:to-[#fbbf24] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="w-16 h-16 bg-gradient-to-br from-[#fbbf24] to-[#f59e0b] rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-md group-hover:bg-white group-hover:text-[#ffffff] transition-all duration-300">
                    <i class="fas fa-handshake text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4 group-hover:text-white text-orange-400">Networking</h3>
                <p class="text-gray-300 group-hover:text-white/90">Rencontrez des professionnels de tous secteurs et développez votre réseau</p>
            </div>

            <!-- Flexibilité -->
            <div class="group cursor-pointer text-center p-8 rounded-2xl bg-[#3a2f2f] hover:bg-gradient-to-br hover:from-[#f59e0b] hover:to-[#fbbf24] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="w-16 h-16 bg-gradient-to-br from-[#fbbf24] to-[#f59e0b] rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-md group-hover:bg-white group-hover:text-[#ffffff] transition-all duration-300">
                    <i class="fas fa-cog text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4 group-hover:text-white text-orange-400">Flexibilité</h3>
                <p class="text-gray-300 group-hover:text-white/90">Formules adaptées à vos besoins, de l'heure au bureau privé</p>
            </div>

            <!-- Confort -->
            <div class="group cursor-pointer text-center p-8 rounded-2xl bg-[#3a2f2f] hover:bg-gradient-to-br hover:from-[#f59e0b] hover:to-[#fbbf24] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="w-16 h-16 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-md group-hover:bg-white  group-hover:text-[#ffffff] transition-all duration-300">
                    <i class="fas fa-coffee text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4 group-hover:text-white text-orange-400">Confort</h3>
                <p class="text-gray-300 group-hover:text-white/90">Espaces ergonomiques avec café à volonté et zones détente</p>
            </div>
        </div>
    </div>
</section>


        <!-- Spaces Section -->
        <section id="spaces" class="py-20 bg-[#2a1f1f] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-4">
                <i class="fas fa-building mr-2"></i>Nos espaces
            </div>
            <h2 class="text-4xl font-bold text-white mb-4">Environnements adaptés</h2>
            <p class="text-xl text-gray-300">Des espaces conçus pour chaque type de travail</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Open Space -->
            <div class="group bg-[#3a2f2f] rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="h-56  bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] flex items-center justify-center relative overflow-hidden">
                    
                    <img src="{{ asset('images/open-space.jpg') }}" alt="">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition-all duration-300"></div>
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-white mb-4">Open Space</h3>
                    <p class="text-gray-300 mb-6">Espace ouvert collaboratif avec des postes de travail flexibles dans une ambiance dynamique.</p>
                    <ul class="space-y-3 mb-8 text-gray-200">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#f59e0b] mr-3"></i>Bureau ajustable
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#f59e0b] mr-3"></i>WiFi haute vitesse
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#f59e0b] mr-3"></i>Accès à l'imprimante
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-[#f59e0b] to-[#fbbf24] text-[#2a1f1f] text-center py-4 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-calendar-plus mr-2"></i>Réserver maintenant
                    </a>
                    
                </div>
            </div>

            <!-- Bureau Privé -->
            <div class="group bg-[#3a2f2f] rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="h-56 bg-gradient-to-br from-[#d8945a] to-[#e6c09a] flex items-center justify-center relative overflow-hidden">
                    <img src="{{ asset('images/Bureau Privé.jpg') }}" alt="">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition-all duration-300"></div>
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-white mb-4">Bureau Privé</h3>
                    <p class="text-gray-300 mb-6">Bureau fermé pour équipe de 2-4 personnes avec intimité et tranquillité garanties.</p>
                    <ul class="space-y-3 mb-8 text-gray-200">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#d8945a] mr-3"></i>Espace fermé
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#d8945a] mr-3"></i>Mobilier complet
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#d8945a] mr-3"></i>Tableau blanc
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-[#d8945a] to-[#e6c09a] text-[#2a1f1f] text-center py-4 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-calendar-plus mr-2"></i>Réserver maintenant
                    </a>
                </div>
            </div>

            <!-- Salle de Réunion -->
            <div class="group bg-[#3a2f2f] rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-[#6a5f4f]/30">
                <div class="h-56 bg-gradient-to-br from-[#f97316] to-[#fb923c] flex items-center justify-center relative overflow-hidden">
                    <img src="{{ asset('images/Salle de Réunion.jpg') }}" alt="">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition-all duration-300"></div>
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-white mb-4">Salle de Réunion</h3>
                    <p class="text-gray-300 mb-6">Salle équipée pour vos réunions et présentations importantes avec écran et vidéoprojecteur.</p>
                    <ul class="space-y-3 mb-8 text-gray-200">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#f97316] mr-3"></i>Écran 65"
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#f97316] mr-3"></i>Système audio/vidéo
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-[#f97316] mr-3"></i>Jusqu'à 12 personnes
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-[#f97316] to-[#fb923c] text-[#2a1f1f] text-center py-4 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-calendar-plus mr-2"></i>Réserver maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


        <!-- Services Section -->
        <section id="services" class="py-20 bg-[#2a1f1fe7] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-4">
                <i class="fas fa-cogs mr-2"></i>Services inclus
            </div>
            <h2 class="text-4xl font-bold text-white mb-4">Tout ce dont vous avez besoin</h2>
            <p class="text-xl text-gray-300">Des services premium pour maximiser votre productivité</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Internet Fibre -->
            <div class="group flex items-start space-x-4 p-6 rounded-2xl bg-[#3a2f2f] hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#2a1f1f] group-hover:text-[#f59e0b] transition-all duration-300">
                    <i class="fas fa-wifi text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-[#2a1f1f] text-white">Internet Fibre</h3>
                    <p class="text-gray-200 group-hover:text-[#2a1f1f]/90">Connexion ultra-rapide 1 Gbit/s avec WiFi dans tout l'espace</p>
                </div>
            </div>

            <!-- Impression/Scan -->
            <div class="group flex items-start space-x-4 p-6 rounded-2xl bg-[#3a2f2f] hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#2a1f1f] group-hover:text-[#f59e0b] transition-all duration-300">
                    <i class="fas fa-print text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-[#2a1f1f]  text-white">Impression/Scan</h3>
                    <p class="text-gray-200 group-hover:text-[#2a1f1f]/90">Imprimantes multifonctions couleur et noir & blanc à disposition</p>
                </div>
            </div>

            <!-- Café & Thé -->
            <div class="group flex items-start space-x-4 p-6 rounded-2xl bg-[#3a2f2f] hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#2a1f1f] group-hover:text-[#f59e0b] transition-all duration-300">
                    <i class="fas fa-mug-hot text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-[#2a1f1f]  text-white">Café & Thé</h3>
                    <p class="text-gray-200 group-hover:text-[#2a1f1f]/90">Machine à café professionnelle et sélection de thés à volonté</p>
                </div>
            </div>

            <!-- Cabines Téléphoniques -->
            <div class="group flex items-start space-x-4 p-6 rounded-2xl bg-[#3a2f2f] hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#2a1f1f] group-hover:text-[#f59e0b] transition-all duration-300">
                    <i class="fas fa-phone text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-[#2a1f1f]  text-white">Cabines Téléphoniques</h3>
                    <p class="text-gray-200 group-hover:text-[#2a1f1f]/90">Espaces isolés pour vos appels importants et confidentiels</p>
                </div>
            </div>

            <!-- Événements -->
            <div class="group flex items-start space-x-4 p-6 rounded-2xl bg-[#3a2f2f] hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#2a1f1f] group-hover:text-[#f59e0b] transition-all duration-300">
                    <i class="fas fa-calendar text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-[#2a1f1f]  text-white">Événements</h3>
                    <p class="text-gray-200 group-hover:text-[#2a1f1f]/90">Ateliers, conférences et événements networking réguliers</p>
                </div>
            </div>

            <!-- Sécurité 24/7 -->
            <div class="group flex items-start space-x-4 p-6 rounded-2xl bg-[#3a2f2f] hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[#2a1f1f] group-hover:text-[#f59e0b] transition-all duration-300">
                    <i class="fas fa-shield-alt text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-[#2a1f1f]  text-white">Sécurité 24/7</h3>
                    <p class="text-gray-200 group-hover:text-[#2a1f1f]/90">Accès sécurisé par badge et surveillance pour votre tranquillité</p>
                </div>
            </div>
        </div>
    </div>
</section>


      
       
<section id="pricing" class="py-20 bg-gradient-to-br from-[#2a1f1f] via-[#3a2f2f] to-[#4a4238] relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-4 shadow-sm">
        <i class="fas fa-tags mr-2"></i>Nos tarifs
      </div>
      <h2 class="text-4xl font-bold text-white mb-4">Tarifs flexibles</h2>
      <p class="text-xl text-gray-300">Choisissez votre espace et la période qui vous convient</p>

      <!-- Switch -->
      <div class="mt-6 flex justify-center space-x-4">
        <button id="hourBtn" class="px-4 py-2 text-[#2a1f1f] bg-[#f59e0b]  rounded-lg font-semibold">Heure</button>
        <button id="dayBtn" class="px-4 py-2  text-[#fbbf24] rounded-lg font-semibold">Jour</button>
        <button id="monthBtn" class="px-4 py-2  text-[#fbbf24] rounded-lg font-semibold">Mois</button>
      </div>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Open Space -->
      <div class="group bg-[#3a2f2f] rounded-3xl shadow-2xl p-8 hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-[#6a5f4f]/30">
        <h3 class="text-2xl font-bold text-white mb-4">Open Space</h3>
        <p class="text-gray-300 mb-6">Postes de travail flexibles dans un espace collaboratif.</p>
        <div class="text-[#f59e0b] font-bold text-3xl mb-6" id="openPrice">5€/heure</div>
        <ul class="space-y-3 mb-6 text-gray-200">
          <li class="flex items-center"><i class="fas fa-check-circle text-[#f59e0b] mr-3"></i>WiFi ultra-rapide</li>
          <li class="flex items-center"><i class="fas fa-check-circle text-[#f59e0b] mr-3"></i>Café & Thé</li>
          <li class="flex items-center"><i class="fas fa-check-circle text-[#f59e0b] mr-3"></i>Accès 24/7</li>
        </ul>
        <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-[#f59e0b] to-[#fbbf24] text-[#2a1f1f] text-center py-4 rounded-xl font-bold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
          <i class="fas fa-calendar-plus mr-2"></i>Réserver maintenant
        </a>
      </div>

      <!-- Bureau Privé -->
      <div class="group bg-[#4a4238] rounded-3xl shadow-2xl p-8 hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-[#6a5f4f]/30">
        <h3 class="text-2xl font-bold text-white mb-4">Bureau Privé</h3>
        <p class="text-gray-300 mb-6">Bureau fermé pour 2-4 personnes.</p>
        <div class="text-[#d8945a] font-bold text-3xl mb-6" id="privatePrice">15€/heure</div>
        <ul class="space-y-3 mb-6 text-gray-200">
          <li class="flex items-center"><i class="fas fa-check-circle text-[#d8945a] mr-3"></i>Mobilier complet</li>
          <li class="flex items-center"><i class="fas fa-check-circle text-[#d8945a] mr-3"></i>Tableau blanc</li>
          <li class="flex items-center"><i class="fas fa-check-circle text-[#d8945a] mr-3"></i>WiFi ultra-rapide</li>
        </ul>
        <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-[#d8945a] to-[#e6c09a] text-white text-center py-4 rounded-xl font-bold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
          <i class="fas fa-calendar-plus mr-2"></i>Réserver maintenant
        </a>
      </div>

      <!-- Salle de Réunion -->
      <div class="group bg-[#3a2f2f] rounded-3xl shadow-2xl p-8 hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-[#6a5f4f]/30">
        <h3 class="text-2xl font-bold text-white mb-4">Salle de Réunion</h3>
        <p class="text-gray-300 mb-6">Salle équipée pour vos réunions et présentations.</p>
        <div class="text-[#f97316] font-bold text-3xl mb-6" id="meetingPrice">25€/heure</div>
        <ul class="space-y-3 mb-6 text-gray-200">
          <li class="flex items-center"><i class="fas fa-check-circle text-[#f97316] mr-3"></i>Écran 65"</li>
          <li class="flex items-center"><i class="fas fa-check-circle text-[#f97316] mr-3"></i>Système audio/vidéo</li>
          <li class="flex items-center"><i class="fas fa-check-circle text-[#f97316] mr-3"></i>Capacité jusqu'à 12 personnes</li>
        </ul>
        <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-[#f97316] to-[#fb923c] text-white text-center py-4 rounded-xl font-bold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
          <i class="fas fa-calendar-plus mr-2"></i>Réserver maintenant
        </a>
      </div>
    </div>
  </div>
  <div class="mt-16 grid md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-shield-alt text-[#2a1f1f] text-xl"></i>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Sécurité Premium</h4>
                        <p class="text-gray-300 text-sm">Accès sécurisé et surveillance 24/7</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#d8945a] to-[#e6c09a] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-concierge-bell text-[#2a1f1f] text-xl"></i>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Service Conciergerie</h4>
                        <p class="text-gray-300 text-sm">Assistance personnalisée</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#f97316] to-[#fb923c] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-coffee text-white text-xl"></i>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Café Premium</h4>
                        <p class="text-gray-300 text-sm">Café d'exception à volonté</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-network-wired text-[#2a1f1f] text-xl"></i>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Réseau Dédié</h4>
                        <p class="text-gray-300 text-sm">Connexion ultra-rapide dédiée</p>
                    </div>
                </div>
</section>



     

        <!-- Testimonials Section -->
        <section id="testimonials" class="py-20 bg-[#2a1f1f] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-4">
                <i class="fas fa-heart mr-2"></i>Témoignages
            </div>
            <h2 class="text-4xl font-bold text-white mb-4">Ce que disent nos membres</h2>
            <p class="text-xl text-gray-300">Découvrez les témoignages de notre communauté</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Témoignage 1 -->
            <div class="bg-[#3a2f2f] rounded-3xl p-8 hover:shadow-2xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="flex text-[#f59e0b]">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-200 mb-8 italic text-lg">
                    "L'ambiance chez CoWork Hub est exceptionnelle. J'ai rencontré des partenaires commerciaux formidables et mon entreprise a vraiment décollé grâce aux connexions que j'ai faites ici."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-full flex items-center justify-center mr-4">
                        <span class="text-[#2a1f1f] font-bold">SM</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white">Sarah Martinez</h4>
                        <p class="text-gray-300 text-sm">Consultante Marketing</p>
                    </div>
                </div>
            </div>

            <!-- Témoignage 2 -->
            <div class="bg-[#3a2f2f] rounded-3xl p-8 hover:shadow-2xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="flex text-[#f59e0b]">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-200 mb-8 italic text-lg">
                    "Les espaces sont magnifiques et parfaitement équipés. Le WiFi ultra-rapide et l'accès 24/7 me permettent de travailler selon mes horaires. Je recommande vivement !"
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#fbbf24] to-[#f59e0b] rounded-full flex items-center justify-center mr-4">
                        <span class="text-[#2a1f1f] font-bold">JD</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white">Jean Dubois</h4>
                        <p class="text-gray-300 text-sm">Développeur Freelance</p>
                    </div>
                </div>
            </div>

            <!-- Témoignage 3 -->
            <div class="bg-[#3a2f2f] rounded-3xl p-8 hover:shadow-2xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="flex text-[#f59e0b]">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-200 mb-8 italic text-lg">
                    "L'équipe est aux petits soins et l'atmosphère est très professionnelle. Les salles de réunion sont parfaites pour recevoir mes clients. Un excellent investissement !"
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-full flex items-center justify-center mr-4">
                        <span class="text-[#2a1f1f] font-bold">AL</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white">Anne Laurent</h4>
                        <p class="text-gray-300 text-sm">Coach Business</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


        <!-- Contact Section -->
        <section id="contact" class="py-20 bg-gradient-to-br from-[#2a1f1f] via-[#3a2f2f] to-[#4a4238] relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 text-[#f59e0b] rounded-full text-sm font-medium mb-4 shadow-sm">
        <i class="fas fa-envelope mr-2"></i>Contact
      </div>
      <h2 class="text-4xl font-bold text-white mb-4">Prêt à nous rejoindre ?</h2>
      <p class="text-xl text-gray-300">Parlons de vos besoins et trouvons la solution parfaite</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-16 text-white">
      <div>
        <h3 class="text-2xl font-bold mb-8">Informations de contact</h3>
        
        <div class="space-y-6">
          <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0">
              <i class="fas fa-map-marker-alt text-[#2a1f1f]"></i>
            </div>
            <div>
              <h4 class="font-semibold mb-1">Adresse</h4>
              <p class="text-gray-300">4EME ETAGE, ROUTE DE RABAT <br>AIN SBAA, CASABLANCA</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0">
              <i class="fas fa-phone text-[#2a1f1f]"></i>
            </div>
            <div>
              <h4 class="font-semibold mb-1">Téléphone</h4>
              <p class="text-gray-300">+212 06 59 59 57 23</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0">
              <i class="fas fa-envelope text-[#2a1f1f]"></i>
            </div>
            <div>
              <h4 class="font-semibold mb-1">Email</h4>
              <p class="text-gray-300">azaalamimad2020@gmail.com</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="w-12 h-12 bg-[#f59e0b] rounded-xl flex items-center justify-center flex-shrink-0">
              <i class="fas fa-clock text-[#2a1f1f]"></i>
            </div>
            <div>
              <h4 class="font-semibold mb-1">Horaires</h4>
              <p class="text-gray-300">Lun - Ven: 24/7<br>Sam - Dim: 8h - 20h</p>
            </div>
          </div>
        </div>

        <div class="mt-12">
          <h4 class="font-semibold mb-4">Suivez-nous</h4>
          <div class="flex space-x-4">
            <a href="#" class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white hover:bg-blue-700 transition-all duration-300 transform hover:scale-110">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center text-white hover:bg-blue-600 transition-all duration-300 transform hover:scale-110">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="w-12 h-12 bg-blue-700 rounded-xl flex items-center justify-center text-white hover:bg-blue-800 transition-all duration-300 transform hover:scale-110">
              <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" class="w-12 h-12 bg-pink-600 rounded-xl flex items-center justify-center text-white hover:bg-pink-700 transition-all duration-300 transform hover:scale-110">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>
      </div>

      <div>
        <div class="bg-[#3a2f2f]/80 p-8 rounded-3xl shadow-2xl border border-[#f59e0b]/20">
          <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                @csrf

            <input type="text" placeholder="Votre nom" name="name" class="w-full px-4 py-3 rounded-lg bg-[#2a1f1f]/70 text-white border border-[#6a5f4f]/30 focus:border-[#f59e0b] outline-none">
            <input type="email" placeholder="Votre email" name="email" class="w-full px-4 py-3 rounded-lg bg-[#2a1f1f]/70 text-white border border-[#6a5f4f]/30 focus:border-[#f59e0b] outline-none">
            <textarea placeholder="Votre message" name="message" class="w-full px-4 py-3 rounded-lg bg-[#2a1f1f]/70 text-white border border-[#6a5f4f]/30 focus:border-[#f59e0b] outline-none h-32"></textarea>
            <button type="submit" class="w-full bg-gradient-to-r from-[#f59e0b] to-[#fbbf24] text-[#2a1f1f] py-4 rounded-xl font-bold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
              Envoyer le message
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- Footer -->
    <footer class="bg-[#2a1f1f] text-white py-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#f59e0b] to-[#fbbf24] rounded-lg flex items-center justify-center">
                        {{-- <i class="fa-solid fa-laptop-code text-[#2a1f1f] text-xl"></i> --}}
                        <img src="{{ asset('images/logo.png') }}" alt="">
                    </div>
                    <span class="text-2xl font-bold">CoWork Hub</span>
                </div>
                <p class="text-gray-300 mb-6 max-w-md">
                    CoWork Hub est votre partenaire pour créer, innover et grandir. Rejoignez une communauté de professionnels passionnés dans un environnement inspirant et moderne.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-[#f59e0b] transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-[#f59e0b] transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-[#f59e0b] transition-colors">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-[#f59e0b] transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-6 text-[#f59e0b]">Liens rapides</h3>
                <ul class="space-y-3">
                    <li><a href="#spaces" class="text-gray-300 hover:text-white transition-colors">Nos espaces</a></li>
                    <li><a href="#services" class="text-gray-300 hover:text-white transition-colors">Services</a></li>
                    <li><a href="#pricing" class="text-gray-300 hover:text-white transition-colors">Tarifs</a></li>
                    <li><a href="#contact" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Blog</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Événements</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold mb-6 text-[#f59e0b]">Contact</h3>
                <ul class="space-y-3 text-gray-300">
                    <li>
                        <i class="fa-solid fa-map-marker-alt mr-2"></i>
                        123 Avenue des Entrepreneurs<br>
                        <span class="ml-4">75001 Paris, France</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone mr-2"></i>
                        +33 1 23 45 67 89
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope mr-2"></i>
                        hello@coworkhub.fr
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
            <p>
                © 2024 CoWork Hub. Tous droits réservés. 
                <span class="mx-4">|</span>
                <a href="#" class="hover:text-white transition-colors">Mentions légales</a>
                <span class="mx-4">|</span>
                <a href="#" class="hover:text-white transition-colors">Politique de confidentialité</a>
            </p>
        </div>
    </div>
</footer>


        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
         <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    mobileMenu.classList.add('hidden');
                }
            });
        });

        
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });

        // Form submission
        const contactForm = document.querySelector('form');
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simulate form submission
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = 'Envoi en cours...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.textContent = 'Message envoyé !';
                submitBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                submitBtn.classList.remove('bg-primary');
                
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
                    submitBtn.classList.add('bg-primary');
                    this.reset();
                }, 2000);
            }, 1500);
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('section > div').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
         tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                        primary: '#8B5E3C',
                        secondary: '#F5F0E9',
                        accent: '#FF6B35',
                        dark: '#2C1810'
                        },
                        fontFamily: {
                            sans: ['Inter', 'system-ui', 'sans-serif']
                        },
                        animation: {
                            'float': 'float 6s ease-in-out infinite',
                            'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                            'fade-in': 'fadeIn 0.5s ease-in-out',
                            'slide-up': 'slideUp 0.6s ease-out'
                        }
                    }
                }
            }
    </script>
    </body>
</html>
