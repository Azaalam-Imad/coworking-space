<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-2xl text-yellow-400 leading-tight">
            {{ __('Coworking Spaces') }}
        </h2>
    </x-slot> --}}

   <div class="py-12 bg-[#2a1f1f] min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-[18rem_1fr] gap-6">

            <div class="lg:hidden mb-4">
            <button 
                onclick="document.getElementById('sidebar').classList.toggle('hidden')" 
                class="w-full bg-yellow-500 text-[#2a1f1f] font-bold py-2 px-4 rounded-lg">
                🎛️ Afficher / Cacher les filtres
            </button>
        </div>
            <!-- Sidebar des filtres -->
        <aside id="sidebar" class="hidden lg:block bg-[#3a2a2a] shadow-lg rounded-lg p-6 border border-yellow-500/20">
                <h3 class="text-lg font-semibold mb-4 text-yellow-300">Filtrer les Espaces</h3>
                <form method="GET" action="{{ route('dashboard') }}" class="space-y-4">

                    <!-- Filtres principaux -->
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-search mr-1"></i>Nom
                            </label>
                            <input type="text" name="name" id="name" value="{{ request('name') }}"
                                   placeholder="Rechercher par nom..."
                                   class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                        </div>

                        <div>
                            <label for="capacity" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-users mr-1"></i>Capacité
                            </label>
                            <select name="capacity" id="capacity"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="">Toutes capacités</option>
                                <option value="1-5" {{ request('capacity') == '1-5' ? 'selected' : '' }}>1-5 personnes</option>
                                <option value="6-10" {{ request('capacity') == '6-10' ? 'selected' : '' }}>6-10 personnes</option>
                                <option value="11-20" {{ request('capacity') == '11-20' ? 'selected' : '' }}>11-20 personnes</option>
                                <option value="20+" {{ request('capacity') == '20+' ? 'selected' : '' }}>20+ personnes</option>
                            </select>
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-building mr-1"></i>Type
                            </label>
                            <select name="type" id="type"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="">Tous types</option>
                                <option value="private-office" {{ request('type') == 'private-office' ? 'selected' : '' }}> Bureau privé</option>
                                <option value="meeting-room" {{ request('type') == 'meeting-room' ? 'selected' : '' }}> Salle de réunion</option>
                                <option value="open-space" {{ request('type') == 'open-space' ? 'selected' : '' }}> Espace ouvert</option>
                                <option value="phone-booth" {{ request('type') == 'phone-booth' ? 'selected' : '' }}> Cabine téléphonique</option>
                                <option value="collaboration-zone" {{ request('type') == 'collaboration-zone' ? 'selected' : '' }}> Zone de collaboration</option>
                            </select>
                        </div>

                        <div>
                            <label for="price_range" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-euro-sign mr-1"></i>Prix (€/heure)
                            </label>
                            <select name="price_range" id="price_range"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="">Tous prix</option>
                                <option value="0-20" {{ request('price_range') == '0-20' ? 'selected' : '' }}> 0-20€</option>
                                <option value="21-50" {{ request('price_range') == '21-50' ? 'selected' : '' }}> 21-50€</option>
                                <option value="51-100" {{ request('price_range') == '51-100' ? 'selected' : '' }}> 51-100€</option>
                                <option value="100+" {{ request('price_range') == '100+' ? 'selected' : '' }}> 100€+</option>
                            </select>
                        </div>

                        <div>
                            <label for="vip_filter" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-crown mr-1"></i>Options Premium
                            </label>
                            <select name="vip_filter" id="vip_filter"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="">Tous les espaces</option>
                                <option value="vip_only" {{ request('vip_filter') == 'vip_only' ? 'selected' : '' }}> VIP uniquement</option>
                                <option value="standard_only" {{ request('vip_filter') == 'standard_only' ? 'selected' : '' }}> Standard uniquement</option>
                            </select>
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-map-marker-alt mr-1"></i>Localisation
                            </label>
                            <input type="text" name="location" id="location" value="{{ request('location') }}"
                                   placeholder="Rechercher par adresse..."
                                   class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                        </div>

                        <div>
                            <label for="availability" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-calendar-check mr-1"></i>Disponibilité
                            </label>
                            <select name="availability" id="availability"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="">Tous les espaces</option>
                                <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}> Disponibles uniquement</option>
                                <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}> Indisponibles uniquement</option>
                            </select>
                        </div>

                        <div>
                            <label for="sort_by" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-sort mr-1"></i>Trier par
                            </label>
                            <select name="sort_by" id="sort_by"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}> Nom</option>
                                <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}> Prix</option>
                                <option value="capacity" {{ request('sort_by') == 'capacity' ? 'selected' : '' }}> Capacité</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}> Date d'ajout</option>
                            </select>
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-yellow-200">
                                <i class="fas fa-sort-amount-down mr-1"></i>Ordre
                            </label>
                            <select name="sort_order" id="sort_order"
                                    class="mt-1 block w-full bg-[#2a1f1f] border-yellow-500/30 text-yellow-100 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                                <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}> Croissant</option>
                                <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}> Décroissant</option>
                            </select>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex flex-col sm:flex-row gap-3 mt-4">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-yellow-500 to-yellow-400 text-[#2a1f1f] font-bold px-6 py-2 rounded-lg hover:from-yellow-400 hover:to-yellow-300 transition-all">
                            Filtrer
                        </button>
                        @if(request()->hasAny(['name','capacity','type','price_range','location','vip_filter','availability','sort_by','sort_order']))
                            <a href="{{ route('dashboard') }}" class="flex-1 text-center border border-yellow-500/30 text-yellow-300 py-2 px-6 rounded-lg hover:bg-yellow-500/10 transition-all">
                                 Effacer 
                            </a>
                        @endif
                    </div>

                </form>
            </aside>

            <!-- Contenu principal -->
            <main class="flex-1">

                <!-- Résultats de recherche -->
                @if(request()->hasAny(['name','capacity','type','price_range','location','vip_filter','availability']))
                    <div class="mb-6 p-4 bg-[#3a2a2a] border border-yellow-500/20 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="text-yellow-300">
                                <i class="fas fa-search mr-2"></i>
                                <span class="font-semibold">{{ $spaces->total() }}</span> espace(s) trouvé(s)
                                @if(request()->hasAny(['name','capacity','type','price_range','location','vip_filter','availability']))
                                    avec les filtres appliqués
                                @endif

                                <!-- Filtres actifs -->
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @if(request('name'))
                                        <span class="px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded text-xs">
                                             Nom: "{{ request('name') }}"
                                        </span>
                                    @endif
                                    @if(request('type'))
                                        <span class="px-2 py-1 bg-blue-500/20 text-blue-300 rounded text-xs">
                                             Type: {{ ucfirst(str_replace('-', ' ', request('type'))) }}
                                        </span>
                                    @endif
                                    @if(request('capacity'))
                                        <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded text-xs">
                                             Capacité: {{ request('capacity') }}
                                        </span>
                                    @endif
                                    @if(request('price_range'))
                                        <span class="px-2 py-1 bg-purple-500/20 text-purple-300 rounded text-xs">
                                             Prix: {{ request('price_range') }}€
                                        </span>
                                    @endif
                                    @if(request('vip_filter'))
                                        <span class="px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded text-xs">
                                             {{ request('vip_filter') === 'vip_only' ? 'VIP uniquement' : 'Standard uniquement' }}
                                        </span>
                                    @endif
                                    @if(request('availability'))
                                        <span class="px-2 py-1 bg-gray-500/20 text-gray-300 rounded text-xs">
                                            {{ request('availability') === 'available' ? ' Disponibles' : ' Indisponibles' }}
                                        </span>
                                    @endif
                                    @if(request('location'))
                                        <span class="px-2 py-1 bg-red-500/20 text-red-300 rounded text-xs">
                                             Lieu: "{{ request('location') }}"
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-sm text-yellow-400">
                                Page {{ $spaces->currentPage() }} sur {{ $spaces->lastPage() }}
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Grille des espaces -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    @forelse($spaces as $space)
                        <div class="bg-[#3a2a2a] border border-yellow-500/20 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 overflow-hidden">
                            @if($space->image)
                                <img src="{{ asset('storage/' . $space->image) }}" alt="{{ $space->name }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-[#2a1f1f] flex items-center justify-center text-yellow-600">No Image</div>
                            @endif
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-3">
                                    <h4 class="text-xl font-bold text-yellow-300">{{ $space->name }}</h4>
                                    <span class="w-[100px] px-2 py-1 text-xs font-semibold rounded-full bg-yellow-500/20 text-yellow-300 border border-yellow-400/30">
                                        {{ ucfirst(str_replace('-', ' ', $space->type)) }}
                                    </span>
                                </div>
                                <p class="text-yellow-100 mb-4">{{ $space->description ?? 'No description available' }}</p>
                                <div class="flex justify-between items-center mb-4 text-yellow-200 text-sm">
                                    <div>Capacity: {{ $space->capacity }}</div>
                                    <div class="text-right">
                                        <div>Price: €{{ $space->price }}/hour</div>
                                        @if($space->is_vip)
                                            <div class="text-yellow-400 font-semibold">
                                                🌟 VIP: €{{ $space->vip_price }}/hour
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($space->is_vip)
                                <div class="mb-4 p-3 bg-gradient-to-r from-yellow-500/20 to-yellow-400/20 border border-yellow-500/50 rounded-lg">
                                    <div class="text-yellow-300 font-semibold text-sm mb-2">🌟 Services VIP Premium</div>
                                    <div class="grid grid-cols-2 gap-1 text-xs text-yellow-100">
                                        @foreach($space->getVipServicesList() as $service)
                                            <div class="flex items-center">
                                                <span class="text-yellow-400 mr-1">✓</span>
                                                {{ $service }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div class="flex justify-center ">
                                    <a href="{{ route('spaces.show', $space->id) }}" class="flex px-7 items-center justify-center bg-gradient-to-r from-yellow-500 to-yellow-400 text-[#2a1f1f] font-bold py-2 rounded-lg hover:from-yellow-400 hover:to-yellow-300 transition-all">
                                        Book Now
                                    </a>
                                    
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 text-yellow-400">
                            No coworking spaces found.
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($spaces->hasPages())
                    <div class="mt-6 text-yellow-300">
                        {{ $spaces->links() }}
                    </div>
                @endif

            </main>

        </div>
    </div>
</x-app-layout>
