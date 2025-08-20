<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-2xl text-yellow-400 leading-tight">
            {{ __('Management') }}
        </h2>
    </x-slot> --}}
    
    <body class="bg-[#2a1f1f] font-sans text-white overflow-x-hidden">

    <!-- Navigation -->
    {{-- <nav class="fixed top-0 w-full bg-[#2a1f1f]/95 backdrop-blur-md shadow-lg z-50 border-b border-[#4a4238]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 gold-gradient rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-shield-alt text-[#2a1f1f] text-lg font-bold"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Admin Dashboard</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300">{{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-[#f59e0b] border border-[#f59e0b] rounded-lg hover:bg-[#f59e0b] hover:text-[#2a1f1f] transition-all duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav> --}}

    <div class="pt-16 min-h-screen">

        <!-- Messages de succès/erreur -->
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
                <div class="p-4 bg-green-500/20 border border-green-500/30 rounded-lg text-green-300">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
                <div class="p-4 bg-red-500/20 border border-red-500/30 rounded-lg text-red-300">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
                <div class="p-4 bg-red-500/20 border border-red-500/30 rounded-lg text-red-300">
                    <h4 class="font-semibold mb-2">Erreurs de validation :</h4>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Header Section -->
        <section class="py-8 dark-gradient">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">Tableau de Bord</h1>
                    <p class="text-gray-300">Gérez vos espaces de coworking et surveillez les statistiques</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    {{-- <a href="{{ route('admin.help') }}"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-xl font-bold transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-question-circle mr-2"></i>Guide d'Aide
                    </a> --}}

                    <button onclick="document.getElementById('spaceModal').classList.remove('hidden')"
                        class="gold-gradient text-[#2a1f1f] px-6 py-3 rounded-xl font-bold hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>Ajouter un espace
                    </button>
                </div>
            </div>
        </section>

        <!-- Messages -->
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-green-500 text-white">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        <section class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Total Bookings -->
                    <div
                        class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-6 border border-[#6a5f4f]/30">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-300 text-sm">Total Réservations</p>
                                <p class="text-3xl font-bold text-white">{{ $totalBookings }}</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Payments -->
                    <div
                        class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-6 border border-[#6a5f4f]/30">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-300 text-sm">Paiements en attente</p>
                                <p class="text-3xl font-bold text-white">{{ $pendingPayments }}</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Revenue -->
                    <div
                        class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-6 border border-[#6a5f4f]/30">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-300 text-sm">Revenus totaux</p>
                                <p class="text-3xl font-bold text-white">{{ number_format($totalRevenue, 2) }}€</p>
                            </div>
                            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-euro-sign text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bookings Section -->
        <section class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-6 border border-[#6a5f4f]/30">
                    <div class="mb-6 flex flex-col justify-between">
                        <h2 class="text-2xl font-bold text-white">Gestion des Réservations</h2>

                        <!-- Filter Form -->
                        <div class="space-y-4">
                            <!-- Première ligne de filtres -->
                            {{-- <div class="flex flex-wrap gap-4">
                                <select id="spaceFilter"
                                    class="px-3 py-2 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white min-w-[150px]">
                                    <option value="">Tous les espaces</option>
                                    @foreach ($spaces as $space)
                                        <option value="{{ $space->id }}">{{ $space->name }}</option>
                                    @endforeach
                                </select>

                                <select id="userFilter"
                                    class="px-3 py-2 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white min-w-[150px]">
                                    <option value="">Tous les utilisateurs</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>

                                <select id="statusFilter"
                                    class="px-3 py-2 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white min-w-[150px]">
                                    <option value="">Tous les statuts</option>
                                    <option value="pending">En attente</option>
                                    <option value="paid">Payé</option>
                                    <option value="cancelled">Annulé</option>
                                </select>
                            </div> --}}

                            <!-- Deuxième ligne - Filtres par date -->
                            {{-- <div class="flex flex-wrap gap-4 items-end">
                                <div>
                                    <label class="block text-gray-300 text-sm mb-1">Date de début</label>
                                    <input type="date" id="startDateFilter"
                                        class="px-3 py-2 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white">
                                </div>

                                <div>
                                    <label class="block text-gray-300 text-sm mb-1">Date de fin</label>
                                    <input type="date" id="endDateFilter"
                                        class="px-3 py-2 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white">
                                </div>

                                <button onclick="filterBookings()"
                                    class="px-4 py-2 bg-[#f59e0b] text-[#2a1f1f] rounded-lg hover:bg-[#fbbf24] transition-colors">
                                    <i class="fas fa-filter mr-2"></i>Filtrer
                                </button>

                                <button onclick="clearBookingFilters()"
                                    class="px-4 py-2 border border-[#6a5f4f] text-gray-300 rounded-lg hover:bg-[#6a5f4f] transition-colors">
                                    <i class="fas fa-times mr-2"></i>Effacer
                                </button>
                            </div> --}}

                            <!-- Filtres rapides pour réservations -->
                            <div
                                class="mt-6 p-5 bg-gradient-to-br from-[#2a1f1f] to-[#3b2c2c] rounded-xl border border-yellow-500/30 shadow-lg">
                                <h4 class="text-yellow-300 font-semibold mb-4 flex items-center">
                                    <i class="fas fa-filter mr-2 text-yellow-400"></i>
                                    Filtres Rapides
                                </h4>

                                <div class="flex flex-wrap gap-3">
                                    <button onclick="filterBookingsByStatus('all')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        Toutes ({{ $allBookings->count() }})
                                    </button>

                                    <button onclick="filterBookingsByStatus('pending')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        En attente ({{ $allBookings->where('payment_status', 'pending')->count() }})
                                    </button>

                                    <button onclick="filterBookingsByStatus('paid')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        Payées ({{ $allBookings->where('payment_status', 'paid')->count() }})
                                    </button>

                                    <button onclick="filterBookingsByStatus('cancelled')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        Annulées ({{ $allBookings->where('payment_status', 'cancelled')->count() }})
                                    </button>

                                    <button onclick="filterBookingsByType('vip')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-semibold bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        VIP ({{ $allBookings->where('is_vip', true)->count() }})
                                    </button>

                                    <button onclick="filterBookingsByType('standard')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        Standard ({{ $allBookings->where('is_vip', false)->count() }})
                                    </button>

                                    <button onclick="filterBookingsByDate('today')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        Aujourd'hui
                                    </button>

                                    <button onclick="filterBookingsByDate('week')"
                                        class="booking-filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                        Cette semaine
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-[#2a1f1f] text-gray-300">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Utilisateur</th>
                                    <th class="px-6 py-4 font-semibold">Espace</th>
                                    <th class="px-6 py-4 font-semibold">Date</th>
                                    <th class="px-6 py-4 font-semibold">Heures</th>
                                    <th class="px-6 py-4 font-semibold">Type</th>
                                    <th class="px-6 py-4 font-semibold">Prix</th>
                                    <th class="px-6 py-4 font-semibold">Statut</th>
                                    <th class="px-6 py-4 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="bookingsTableBody">
                                @foreach ($bookings as $booking)
                                    <tr class="border-b text-white border-[#6a5f4f]/20 booking-row"
                                        data-status="{{ $booking->payment_status }}"
                                        data-vip="{{ $booking->is_vip ? 'true' : 'false' }}"
                                        data-date="{{ $booking->start_time->format('Y-m-d') }}"
                                        data-user="{{ strtolower($booking->user->name) }}"
                                        data-space="{{ strtolower($booking->space->name) }}">
                                        <td class="px-6 py-4">{{ $booking->user->name }}</td>
                                        <td class="px-6 py-4">{{ $booking->space->name }}</td>
                                        <td class="px-6 py-4">
                                            {{ $booking->start_time->format('d/m/Y') }}<br>
                                            <span class="text-sm text-gray-400">
                                                {{ $booking->start_time->format('H:i') }} -
                                                {{ $booking->end_time->format('H:i') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $booking->start_time->diffInHours($booking->end_time) }}h
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($booking->is_vip)
                                                <span class="px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded-lg">
                                                    🌟 VIP
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-500/20 text-gray-300 rounded-lg">
                                                    Standard
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">{{ number_format($booking->total_price, 2) }}€</td>
                                        <td class="px-6 py-4">
                                            @if ($booking->payment_status === 'paid')
                                                <span class="px-2 py-1 bg-green-500 text-black rounded-lg">Payé</span>
                                            @elseif($booking->payment_status === 'pending')
                                                <span class="px-2 py-1 bg-yellow-500 text-black rounded-lg">En
                                                    attente</span>
                                            @else
                                                <span class="px-2 py-1 bg-red-500 text-black rounded-lg">Annulé</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 flex space-x-2">
                                            <button onclick="updateBookingStatus({{ $booking->id }}, 'paid')"
                                                class="px-3 py-1 bg-green-500 rounded-lg hover:bg-green-600 text-white">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button onclick="updateBookingStatus({{ $booking->id }}, 'cancelled')"
                                                class="px-3 py-1 bg-red-500 rounded-lg hover:bg-red-600 text-white">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <button onclick="deleteBooking({{ $booking->id }})"
                                                class="px-3 py-1 bg-gray-500 rounded-lg hover:bg-gray-600 text-white">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination des réservations -->
                    <div class="mt-6 flex justify-between items-center">
                        <div class="text-yellow-200 text-sm">
                            Affichage de {{ $bookings->firstItem() ?? 0 }} à {{ $bookings->lastItem() ?? 0 }}
                            sur {{ $bookings->total() }} réservations
                        </div>
                        <div class="flex space-x-1">
                            {{ $bookings->appends(request()->query())->links('pagination.custom-admin') }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Spaces Table -->
        <section class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-6 border border-[#6a5f4f]/30">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-white">Gestion des Espaces</h2>
                        <div class="text-yellow-200">
                            Total: {{ $spaces->count() }} espaces
                        </div>
                    </div>

                    <!-- Filtres rapides pour admin -->
                    <div
                        class="mb-6 p-5 bg-gradient-to-br from-[#2a1f1f] to-[#3b2c2c] rounded-xl border border-yellow-500/30 shadow-lg">
                        <h4 class="text-yellow-300 font-semibold mb-4 flex items-center">
                            <i class="fas fa-filter mr-2 text-yellow-400"></i>
                            Filtres Rapides
                        </h4>

                        <div class="flex flex-wrap gap-3">
                            <button onclick="filterSpaces('all')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                Tous ({{ $allSpaces->count() }})
                            </button>

                            <button onclick="filterSpaces('available')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                Disponibles ({{ $allSpaces->where('available', true)->count() }})
                            </button>

                            <button onclick="filterSpaces('unavailable')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                Indisponibles ({{ $allSpaces->where('available', false)->count() }})
                            </button>

                            <button onclick="filterSpaces('vip')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-semibold bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                🌟 VIP ({{ $allSpaces->where('is_vip', true)->count() }})
                            </button>

                            <button onclick="filterSpaces('standard')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                Standard ({{ $allSpaces->where('is_vip', false)->count() }})
                            </button>

                            <button onclick="filterSpaces('meeting-room')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                Salles réunion ({{ $allSpaces->where('type', 'meeting-room')->count() }})
                            </button>

                            <button onclick="filterSpaces('private-office')"
                                class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-[#1f1f1f] text-gray-200 border border-gray-600 hover:bg-yellow-500 hover:text-black hover:border-yellow-400 focus:ring-2 focus:ring-yellow-400 transition">
                                Bureaux privés ({{ $allSpaces->where('type', 'private-office')->count() }})
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table id="spaces-table" class="w-full text-left">
                            <thead class="bg-[#2a1f1f] text-gray-300">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Espace</th>
                                    <th class="px-6 py-4 font-semibold">Adresse</th>
                                    <th class="px-6 py-4 font-semibold">Statut</th>
                                    <th class="px-6 py-4 font-semibold">Capacité</th>
                                    <th class="px-6 py-4 font-semibold">Prix/heure</th>
                                    <th class="px-6 py-4 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="spaces-table-body">
                                @foreach ($spaces as $space)
                                    <tr class="border-b text-white border-[#6a5f4f]/20 space-row"
                                        data-type="{{ $space->type }}"
                                        data-vip="{{ $space->is_vip ? 'true' : 'false' }}"
                                        data-available="{{ $space->available ? 'true' : 'false' }}">
                                        <td class="px-6 py-4">
                                            {{ $space->name }}
                                            {{-- @if ($space->is_vip) --}}
                                            {{-- <span class="vip-badge ml-2 px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded text-xs">🌟 VIP</span> --}}
                                            {{-- @endif --}}
                                        </td>
                                        <td class="px-6 py-4">{{ $space->adress }}</td>
                                        <td class="px-6 py-4">
                                            @if ($space->available)
                                                <span
                                                    class="status-available px-2 py-1 bg-green-500 text-black rounded-lg">Disponible</span>
                                            @else
                                                <span
                                                    class="status-unavailable px-2 py-1 bg-red-500 text-black rounded-lg">Occupé</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-white">{{ $space->capacity }} places</div>
                                            <div class="text-xs text-gray-400">
                                                @if ($space->hasActiveBookings())
                                                    Réservé
                                                @else
                                                    Libre
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">€{{ $space->price }}</td>
                                        <td class="px-6 py-4 flex space-x-2">
                                            <!-- Edit Button -->
                                            <button
                                                onclick="openEditModal(
        {{ $space->id }},
        @js($space->name),
        @js($space->adress),
        {{ $space->capacity }},
        {{ $space->price }},
        {{ $space->available ? 1 : 0 }},
        @js($space->description),
        @js($space->type)
    )"
                                                class="px-3 py-1 bg-blue-500 rounded-lg hover:bg-blue-600 text-white">
                                                <i class="fas fa-edit"></i>
                                            </button>


                                            <!-- Delete -->
                                            <form action="{{ route('spaces.destroy', $space->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 bg-red-500 rounded-lg hover:bg-red-600">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Pagination des espaces -->
                        <div class="mt-6 flex justify-between items-center">
                            <div class="text-yellow-200 text-sm">
                                Affichage de {{ $spaces->firstItem() ?? 0 }} à {{ $spaces->lastItem() ?? 0 }}
                                sur {{ $spaces->total() }} espaces
                            </div>
                            <div class="flex space-x-1">
                                {{ $spaces->appends(request()->query())->links('pagination.custom-admin') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
    <!-- Add Space Modal -->
    <div id="spaceModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 overflow-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-8 w-full max-w-4xl border border-[#6a5f4f]/30">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-white">Ajouter un Espace</h3>
                    <button onclick="document.getElementById('spaceModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form action="{{ route('spaces.store') }}" method="POST" class="space-y-6"
                    enctype="multipart/form-data" id="spaceForm">
                    @csrf

                    <!-- Messages d'erreur -->
                    <div id="errorMessages" class="hidden bg-red-500/20 border border-red-500/30 rounded-lg p-4">
                        <h4 class="text-red-300 font-semibold mb-2"> Erreurs de validation :</h4>
                        <ul id="errorList" class="text-red-200 text-sm space-y-1"></ul>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-300 mb-2">
                                Nom de l'espace <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="name" required minlength="3" maxlength="255"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"
                                placeholder="Ex: Salle de réunion Executive">
                            <p class="text-xs text-gray-400 mt-1">Minimum 3 caractères, maximum 255</p>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">
                                Type de l'espace <span class="text-red-400">*</span>
                            </label>
                            <select name="type" required
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                                <option value="">Choisir un type...</option>
                                <option value="private-office">Bureau privé</option>
                                <option value="meeting-room">Salle de réunion</option>
                                <option value="open-space">Espace ouvert</option>
                                <option value="phone-booth">Cabine téléphonique</option>
                                <option value="collaboration-zone">Zone de collaboration</option>
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Sélectionnez le type d'espace</p>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">
                                Adresse complète <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="adress" required minlength="10" maxlength="500"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"
                                placeholder="Ex: 123 Avenue Mohammed V, Casablanca, Maroc">
                            <p class="text-xs text-gray-400 mt-1">Adresse complète (minimum 10 caractères)</p>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">
                                Capacité <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="capacity" required min="1" max="100"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"
                                placeholder="Ex: 10">
                            <p class="text-xs text-gray-400 mt-1">Nombre de personnes (1-100)</p>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">
                                Prix/heure (€) <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="price" step="0.01" required min="0"
                                max="1000"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"
                                placeholder="Ex: 25.00">
                            <p class="text-xs text-gray-400 mt-1">Prix en euros (0-1000€)</p>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Image de l'espace</label>
                            <input type="file" name="image"
                                accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                            <p class="text-xs text-gray-400 mt-1">Formats acceptés: JPEG, PNG, JPG, GIF, SVG (max 2MB)
                            </p>
                        </div>

                        <!-- Option VIP -->
                        <div
                            class="md:col-span-2 bg-gradient-to-r from-yellow-500/10 to-yellow-400/10 border border-yellow-500/30 rounded-lg p-4">
                            <div class="flex items-center mb-3">
                                <input type="checkbox" name="is_vip" id="is_vip" value="1"
                                    class="mr-3 w-4 h-4 text-yellow-500 bg-[#2a1f1f] border-yellow-500 rounded focus:ring-yellow-500">
                                <label for="is_vip" class="text-yellow-300 font-semibold">
                                    🌟 Espace VIP Premium
                                </label>
                            </div>

                            <div id="vip_fields" class="space-y-4 hidden">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-yellow-300 mb-2">Prix VIP/heure (€)</label>
                                        <input type="number" name="vip_price" step="0.01" min="0"
                                            class="w-full px-4 py-3 bg-[#2a1f1f] border border-yellow-500/50 rounded-lg text-white focus:outline-none focus:border-yellow-500"
                                            placeholder="Ex: 45.00">
                                        <p class="text-xs text-yellow-200 mt-1">Prix premium avec services inclus</p>
                                    </div>

                                    <div>
                                        <label class="block text-yellow-300 mb-2">Services VIP</label>
                                        <div class="grid grid-cols-1 gap-2">
                                            <label class="flex items-center text-sm text-yellow-200">
                                                <input type="checkbox" name="vip_services[]"
                                                    value="Café premium illimité" class="mr-2">
                                                Café premium illimité
                                            </label>
                                            <label class="flex items-center text-sm text-yellow-200">
                                                <input type="checkbox" name="vip_services[]"
                                                    value="Accès prioritaire" class="mr-2">
                                                Accès prioritaire
                                            </label>
                                            <label class="flex items-center text-sm text-yellow-200">
                                                <input type="checkbox" name="vip_services[]"
                                                    value="Conciergerie dédiée" class="mr-2">
                                                Conciergerie dédiée
                                            </label>
                                            <label class="flex items-center text-sm text-yellow-200">
                                                <input type="checkbox" name="vip_services[]"
                                                    value="Équipement haut de gamme" class="mr-2">
                                                Équipement haut de gamme
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-yellow-300 mb-2">Description VIP</label>
                                    <textarea name="vip_description" rows="3"
                                        class="w-full px-4 py-3 bg-[#2a1f1f] border border-yellow-500/50 rounded-lg text-white focus:outline-none focus:border-yellow-500"
                                        placeholder="Décrivez l'expérience VIP unique..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-300 mb-2">
                                Description <span class="text-red-400">*</span>
                            </label>
                            <textarea name="description" rows="3" required minlength="20" maxlength="1000"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"
                                placeholder="Décrivez l'espace, ses équipements, son ambiance... (minimum 20 caractères)"></textarea>
                            <p class="text-xs text-gray-400 mt-1">Description détaillée (20-1000 caractères)</p>
                        </div>

                        <div class="md:col-span-2">
                            <div class="flex items-center bg-green-500/10 border border-green-500/30 rounded-lg p-4">
                                <input type="checkbox" name="available" id="available" checked class="mr-3 w-4 h-4">
                                <label for="available" class="text-green-300 font-medium">
                                    Espace disponible pour les réservations
                                </label>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">
                                Important : Décochez seulement si l'espace est temporairement indisponible
                            </p>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-6 flex-wrap gap-4">
                        <!-- Boutons de test -->
                        <div class="flex space-x-2">

                            {{-- <button type="button" onclick="fillVipTestData()"
                                class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-lg text-sm font-semibold">
                                <i class="fas fa-crown mr-1"></i>Test VIP
                            </button> --}}
                        </div>

                        <div class="flex space-x-4">
                            <button type="button"
                                onclick="document.getElementById('spaceModal').classList.add('hidden')"
                                class="px-6 py-3 border border-[#6a5f4f] text-gray-300 rounded-lg hover:bg-[#6a5f4f] transition-colors">
                                Annuler
                            </button>
                            <button type="submit" id="submitBtn"
                                class="gold-gradient text-[#2a1f1f] px-6 py-3 rounded-lg font-bold hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-save mr-2"></i>Sauvegarder
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Update Space Modal -->
    <div id="updateModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 overflow-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                class="bg-gradient-to-br from-[#4a4238] to-[#5d5447] rounded-2xl p-8 w-full max-w-4xl border border-[#6a5f4f]/30">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-white">Mettre à jour un Espace</h3>
                    <button onclick="document.getElementById('updateModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="updateForm" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-300 mb-2">Nom de l'espace</label>
                            <input type="text" name="name" id="updateName"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Type de l'espace</label>
                            <input type="text" name="type" id="updateType"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"
                                placeholder="Ex: Bureau, Salle de réunion...">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Adresse</label>
                            <input type="text" name="adress" id="updateAddress"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Capacité</label>
                            <input type="number" name="capacity" id="updateCapacity"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Prix/heure (€)</label>
                            <input type="number" name="price" step="0.01" id="updatePrice"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Image de l'espace</label>
                            <input type="file" name="image" id="updateImage" accept="image/*"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]">
                            <div id="currentImage" class="mt-2"></div>
                        </div>
                        <div>
                            <label class="block text-gray-300 mb-2">Description</label>
                            <textarea name="description" rows="3" id="updateDescription"
                                class="w-full px-4 py-3 bg-[#2a1f1f] border border-[#6a5f4f] rounded-lg text-white focus:outline-none focus:border-[#f59e0b]"></textarea>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="available" id="updateAvailable" class="mr-2">
                            <span class="text-gray-300">Disponible</span>
                        </div>

                    </div>

                    <div class="flex justify-end space-x-4 pt-6 flex-wrap">
                        <button type="button"
                            onclick="document.getElementById('updateModal').classList.add('hidden')"
                            class="px-6 py-3 border border-[#6a5f4f] text-gray-300 rounded-lg hover:bg-[#6a5f4f] transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="gold-gradient text-[#2a1f1f] px-6 py-3 rounded-lg font-bold hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-save mr-2"></i>Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script>
        function openEditModal(id, name, adress, capacity, price, available, description, type) {
            const form = document.getElementById('updateForm');
            form.action = '{{ url('spaces') }}' + '/' + id;

            document.getElementById('updateName').value = name;
            document.getElementById('updateAddress').value = adress;
            document.getElementById('updateCapacity').value = capacity;
            document.getElementById('updatePrice').value = price;
            document.getElementById('updateAvailable').checked = available ? true : false;
            document.getElementById('updateDescription').value = description;
            document.getElementById('updateType').value = type;

            document.getElementById('updateModal').classList.remove('hidden');
        }

        function filterBookings() {
            const spaceId = document.getElementById('spaceFilter').value;
            const userId = document.getElementById('userFilter').value;
            const status = document.getElementById('statusFilter').value;
            const startDate = document.getElementById('startDateFilter').value;
            const endDate = document.getElementById('endDateFilter').value;

            fetch('/admin/filter-bookings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        space_id: spaceId,
                        user_id: userId,
                        payment_status: status,
                        start_date: startDate,
                        end_date: endDate
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success !== false) {
                        document.getElementById('bookingsTableBody').innerHTML = data.html;
                    } else {
                        console.error('Filter error:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur lors du filtrage des réservations');
                });
        }

        function clearFilters() {
            document.getElementById('spaceFilter').value = '';
            document.getElementById('userFilter').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('startDateFilter').value = '';
            document.getElementById('endDateFilter').value = '';

            // Recharger toutes les réservations
            location.reload();
        }

        function updateBookingStatus(bookingId, status) {
            fetch(`/admin/bookings/${bookingId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        payment_status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function deleteBooking(bookingId) {
            // if (confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?')) {
            fetch(`/admin/bookings/${bookingId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            // }
        }

        // Validation du formulaire d'ajout d'espace (simplifiée)
        document.getElementById('spaceForm').addEventListener('submit', function(e) {
            const errors = [];
            const errorMessages = document.getElementById('errorMessages');
            const errorList = document.getElementById('errorList');

            // Validation basique seulement
            const name = document.querySelector('input[name="name"]').value.trim();
            const type = document.querySelector('select[name="type"]').value;
            const capacity = document.querySelector('input[name="capacity"]').value;
            const price = document.querySelector('input[name="price"]').value;
            const address = document.querySelector('input[name="adress"]').value.trim();
            const description = document.querySelector('textarea[name="description"]').value.trim();

            // Vérifications minimales
            if (!name) errors.push('Le nom est obligatoire');
            if (!type) errors.push('Le type est obligatoire');
            if (!capacity) errors.push('La capacité est obligatoire');
            if (!price) errors.push('Le prix est obligatoire');
            if (!address) errors.push('L\'adresse est obligatoire');
            if (!description) errors.push('La description est obligatoire');

            // Si erreurs critiques seulement
            if (errors.length > 0) {
                e.preventDefault();
                errorList.innerHTML = errors.map(error => `<li>• ${error}</li>`).join('');
                errorMessages.classList.remove('hidden');
                errorMessages.scrollIntoView({
                    behavior: 'smooth'
                });

                // Afficher un message d'aide
                alert('Veuillez remplir tous les champs obligatoires marqués d\'une étoile (*)');
            } else {
                errorMessages.classList.add('hidden');

                // Afficher un message de confirmation
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Création en cours...';
                submitBtn.disabled = true;
            }
        });

        // Validation en temps réel
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', function() {
                // Retirer la bordure rouge si le champ devient valide
                if (this.checkValidity()) {
                    this.classList.remove('border-red-500');
                    this.classList.add('border-[#6a5f4f]');
                } else {
                    this.classList.add('border-red-500');
                    this.classList.remove('border-[#6a5f4f]');
                }
            });
        });

        // Gestion de l'affichage des champs VIP
        const vipCheckbox = document.getElementById('is_vip');
        const vipFields = document.getElementById('vip_fields');

        if (vipCheckbox && vipFields) {
            vipCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    vipFields.classList.remove('hidden');
                } else {
                    vipFields.classList.add('hidden');
                }
            });
        }

        // Fonction pour remplir le formulaire avec des données de test
        function fillTestData() {
            const timestamp = new Date().getTime();

            document.querySelector('input[name="name"]').value = `Espace Test ${timestamp}`;
            document.querySelector('select[name="type"]').value = 'meeting-room';
            document.querySelector('input[name="capacity"]').value = '10';
            document.querySelector('input[name="price"]').value = '35.00';
            document.querySelector('input[name="adress"]').value = '123 Avenue Mohammed V, Casablanca 20000, Maroc';
            document.querySelector('textarea[name="description"]').value =
                'Salle de réunion moderne équipée d\'un écran interactif, système de visioconférence, tableau blanc, climatisation et WiFi haut débit. Parfaite pour les réunions d\'équipe et présentations professionnelles.';
            document.querySelector('input[name="available"]').checked = true;

            // Masquer les erreurs
            document.getElementById('errorMessages').classList.add('hidden');

            // Notification
            alert('✅ Formulaire rempli avec des données de test valides !');
        }

        // Fonction pour remplir avec des données VIP
        function fillVipTestData() {
            fillTestData(); // Remplir les données de base

            // Activer VIP
            document.getElementById('is_vip').checked = true;
            document.getElementById('vip_fields').classList.remove('hidden');

            // Remplir les champs VIP
            document.querySelector('input[name="vip_price"]').value = '65.00';
            document.querySelector('textarea[name="vip_description"]').value =
                'Expérience premium avec services de conciergerie, équipements haut de gamme et accès prioritaire à tous les services.';

            // Cocher quelques services VIP
            const services = document.querySelectorAll('input[name="vip_services[]"]');
            services[0].checked = true; // Café premium
            services[1].checked = true; // Accès prioritaire
            services[3].checked = true; // Équipement haut de gamme

            alert('✅ Formulaire rempli avec des données VIP de test !');
        }

        // Fonction pour filtrer les espaces dans l'admin
        function filterSpaces(filter) {
            console.log('🔍 Filtrage espaces:', filter);
            const rows = document.querySelectorAll('.space-row');
            console.log('📊 Lignes trouvées:', rows.length);
            let visibleCount = 0;

            // Réinitialiser les styles des boutons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-yellow-600', 'text-black');
                btn.classList.add('bg-gray-600', 'text-white');
            });

            // Mettre en surbrillance le bouton actif
            if (event && event.target) {
                event.target.classList.remove('bg-gray-600', 'text-white');
                event.target.classList.add('bg-yellow-600', 'text-black');
            }

            rows.forEach((row, index) => {
                let show = false;
                const type = row.getAttribute('data-type');
                const isVip = row.getAttribute('data-vip') === 'true';
                const isAvailable = row.getAttribute('data-available') === 'true';

                console.log(`📋 Ligne ${index}:`, {
                    type,
                    isVip,
                    isAvailable
                });

                switch (filter) {
                    case 'all':
                        show = true;
                        break;
                    case 'available':
                        show = isAvailable;
                        break;
                    case 'unavailable':
                        show = !isAvailable;
                        break;
                    case 'vip':
                        show = isVip;
                        break;
                    case 'standard':
                        show = !isVip;
                        break;
                    case 'meeting-room':
                        show = type === 'meeting-room';
                        break;
                    case 'private-office':
                        show = type === 'private-office';
                        break;
                }

                if (show) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            console.log(`✅ Filtrage espaces: ${filter} - ${visibleCount} résultats`);
        }

        // Fonction pour filtrer les réservations par statut
        function filterBookingsByStatus(status) {
            const rows = document.querySelectorAll('.booking-row');
            let visibleCount = 0;

            // Réinitialiser les styles des boutons
            document.querySelectorAll('.booking-filter-btn').forEach(btn => {
                btn.classList.remove('bg-yellow-600', 'text-black');
                btn.classList.add('bg-gray-600', 'text-white');
            });

            // Mettre en surbrillance le bouton actif
            event.target.classList.remove('bg-gray-600', 'text-white');
            event.target.classList.add('bg-yellow-600', 'text-black');

            rows.forEach(row => {
                let show = false;
                const rowStatus = row.getAttribute('data-status');

                if (status === 'all') {
                    show = true;
                } else {
                    show = rowStatus === status;
                }

                if (show) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            console.log(`Filtrage réservations par statut: ${status} - ${visibleCount} résultats`);
        }

        // Fonction pour filtrer les réservations par type (VIP/Standard)
        function filterBookingsByType(type) {
            const rows = document.querySelectorAll('.booking-row');
            let visibleCount = 0;

            // Réinitialiser les styles des boutons
            document.querySelectorAll('.booking-filter-btn').forEach(btn => {
                btn.classList.remove('bg-yellow-600', 'text-black');
                btn.classList.add('bg-gray-600', 'text-white');
            });

            // Mettre en surbrillance le bouton actif
            event.target.classList.remove('bg-gray-600', 'text-white');
            event.target.classList.add('bg-yellow-600', 'text-black');

            rows.forEach(row => {
                let show = false;
                const isVip = row.getAttribute('data-vip') === 'true';

                if (type === 'vip') {
                    show = isVip;
                } else if (type === 'standard') {
                    show = !isVip;
                }

                if (show) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            console.log(`Filtrage réservations par type: ${type} - ${visibleCount} résultats`);
        }

        // Fonction pour filtrer les réservations par date
        function filterBookingsByDate(period) {
            const rows = document.querySelectorAll('.booking-row');
            let visibleCount = 0;
            const today = new Date();
            const todayStr = today.toISOString().split('T')[0];

            // Calculer le début de la semaine (lundi)
            const startOfWeek = new Date(today);
            const day = today.getDay();
            const diff = today.getDate() - day + (day === 0 ? -6 : 1);
            startOfWeek.setDate(diff);
            const startOfWeekStr = startOfWeek.toISOString().split('T')[0];

            // Calculer la fin de la semaine (dimanche)
            const endOfWeek = new Date(startOfWeek);
            endOfWeek.setDate(startOfWeek.getDate() + 6);
            const endOfWeekStr = endOfWeek.toISOString().split('T')[0];

            // Réinitialiser les styles des boutons
            document.querySelectorAll('.booking-filter-btn').forEach(btn => {
                btn.classList.remove('bg-yellow-600', 'text-black');
                btn.classList.add('bg-gray-600', 'text-white');
            });

            // Mettre en surbrillance le bouton actif
            event.target.classList.remove('bg-gray-600', 'text-white');
            event.target.classList.add('bg-yellow-600', 'text-black');

            rows.forEach(row => {
                let show = false;
                const bookingDate = row.getAttribute('data-date');

                if (period === 'today') {
                    show = bookingDate === todayStr;
                } else if (period === 'week') {
                    show = bookingDate >= startOfWeekStr && bookingDate <= endOfWeekStr;
                }

                if (show) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            console.log(`Filtrage réservations par date: ${period} - ${visibleCount} résultats`);
        }

        // Fonction pour effacer les filtres des réservations
        function clearBookingFilters() {
            const rows = document.querySelectorAll('.booking-row');

            // Réinitialiser les styles des boutons
            document.querySelectorAll('.booking-filter-btn').forEach(btn => {
                btn.classList.remove('bg-yellow-600', 'text-black');
                btn.classList.add('bg-gray-600', 'text-white');
            });

            // Afficher toutes les lignes
            rows.forEach(row => {
                row.style.display = '';
            });

            console.log('Filtres des réservations effacés');
        }
    </script>

</body>
</x-app-layout>
