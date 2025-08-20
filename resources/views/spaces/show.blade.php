<x-app-layout>
    <div class="bg-[#2a1f1f] min-h-screen">

        <!-- Cover Image -->
        @if ($space->image)
            <div class="relative w-full h-[400px] lg:h-[500px]">
                <img src="{{ Storage::url($space->image) }}" alt="{{ $space->name }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-yellow-300 drop-shadow-lg">
                        {{ $space->name }}
                    </h1>
                </div>
            </div>
        @endif

        <div class="max-w-7xl mx-auto px-6 lg:px-8 -mt-12 relative z-10">
            <div class="bg-[#3b2c2c] overflow-hidden shadow-lg sm:rounded-2xl p-6">

                <!-- Breadcrumb -->
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2 text-yellow-400 text-sm">
                        <li>
                            <a href="{{ route('dashboard') }}" class="hover:text-yellow-300">Espaces</a>
                        </li>
                        <li>/</li>
                        <li class="text-gray-400">{{ $space->name }}</li>
                    </ol>
                </nav>

                <!-- Content Grid -->
                <div class="flex flex-col lg:flex-row gap-6">

    <!-- Booking Form -->
    <div class="w-full lg:w-1/3 bg-[#2a1f1f] border border-yellow-500 rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-semibold text-yellow-300 mb-6"> Réserver</h2>
        @auth
            <form id="bookingForm" class="space-y-4">
                @csrf
                <input type="hidden" name="space_id" value="{{ $space->id }}">

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-yellow-400">Choisissez une date</label>
                    <div id="calendar" class="bg-[#3b2c2c] text-gray-200 rounded-md p-2"></div>
                    <input type="hidden" id="date" name="date" required>
                </div>

                <!-- Start Time -->
                <div>
                    <label for="start_time" class="block text-sm font-medium mb-1 text-yellow-400">Heure de début</label>
                    <select id="start_time" name="start_time" required
                        class="w-full px-3 py-2 border border-yellow-500 bg-[#3b2c2c] text-gray-200 rounded-md">
                        <option value="">Sélectionnez une date</option>
                    </select>
                </div>

                <!-- Duration -->
                <div>
                    <label for="duration" class="block text-sm font-medium mb-1 text-yellow-400">Durée</label>
                    <select id="duration" name="duration" required
                        class="w-full px-3 py-2 border border-yellow-500 bg-[#3b2c2c] text-gray-200 rounded-md">
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}">{{ $i }} heure{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>

                <!-- VIP Option -->
                @if ($space->is_vip)
                    <div class="bg-gradient-to-r from-yellow-500/20 to-yellow-400/20 border border-yellow-500/50 rounded-lg p-4">
                        <label class="flex items-center mb-3">
                            <input type="checkbox" id="vip_option" name="vip_option" value="1"
                                class="mr-3 w-4 h-4 text-yellow-500 bg-[#3b2c2c] border-yellow-500 rounded focus:ring-yellow-500">
                            <span class="text-yellow-300 font-semibold">
                                🌟 Option VIP (+€{{ number_format($space->vip_price - $space->price, 2) }}/h)
                            </span>
                        </label>
                        <ul class="text-sm text-yellow-100 space-y-1">
                            @foreach ($space->getVipServicesList() as $service)
                                <li>✔ {{ $service }}</li>
                            @endforeach
                        </ul>
                        @if ($space->vip_description)
                            <p class="mt-3 text-sm text-yellow-200 italic">{{ $space->vip_description }}</p>
                        @endif
                    </div>
                @endif

                <!-- Price Calculation -->
                <div id="priceCalculation" class="hidden p-4 bg-[#3b2c2c] border border-yellow-500 rounded-md">
                    <div class="flex justify-between text-yellow-300">
                        <span>Prix total :</span>
                        <span id="totalPrice" class="text-lg font-bold text-green-400">{{ $space->price }}€</span>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-yellow-500 text-[#2a1f1f] font-bold py-2 px-4 rounded-md hover:bg-yellow-400 transition">
                    Réserver maintenant
                </button>
            </form>

            <div id="bookingMessage" class="hidden mt-4 p-4 rounded-md"></div>
        @else
            <div class="text-center">
                <p class="text-sm text-gray-300">Vous devez être connecté pour réserver.</p>
                <a href="{{ route('login') }}"
                    class="mt-3 inline-block px-4 py-2 bg-yellow-500 text-[#2a1f1f] font-bold rounded-md hover:bg-yellow-400">
                    Se connecter
                </a>
            </div>
        @endauth
    </div>

    <!-- Space Details -->
    <div class="w-full lg:w-2/3 space-y-6">
        <!-- Image -->
        <img src="{{ Storage::url($space->image) }}" alt="{{ $space->name }}"
            class="w-full h-64 object-cover rounded-2xl shadow-md border border-yellow-500/30">

        <!-- Details Card -->
        <div class="bg-[#3b2c2c] border border-yellow-500/30 rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-yellow-300 mb-6"> Détails de l’espace</h2>

            <div class="space-y-3 text-gray-300">
                <p><span class="text-yellow-400 font-semibold"> Adresse :</span> {{ $space->adress }}</p>
                <p><span class="text-yellow-400 font-semibold"> Capacité :</span> {{ $space->capacity }} personnes</p>
                <p class="text-green-400 font-bold text-2xl"> {{ number_format($space->price, 2) }} €/h</p>
            </div>

            @if ($space->description)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-yellow-400 mb-2"> Description</h3>
                    <p class="text-gray-200 leading-relaxed">{{ $space->description }}</p>
                </div>
            @endif
        </div>
    </div>

</div>

            </div>
        </div>
    </div>

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('calendar');
                const dateInput = document.getElementById('date');
                const startTimeSelect = document.getElementById('start_time');

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'fr', 
                    selectable: true,
                    validRange: {
                        start: new Date().toISOString().split("T")[0]
                    }, 
                    dateClick: function(info) {
                        dateInput.value = info.dateStr; 
                        startTimeSelect.innerHTML = '<option>Chargement...</option>';
                        startTimeSelect.disabled = true;

                        // Charger créneaux disponibles
                        fetch(`/spaces/{{ $space->id }}/available-times?date=${info.dateStr}`)
                            .then(res => res.json())
                            .then(data => {
                                startTimeSelect.innerHTML = '';
                                if (!data || data.length === 0) {
                                    startTimeSelect.innerHTML =
                                        '<option value="">Aucun créneau disponible</option>';
                                } else {
                                    data.forEach(slot => {
                                        const opt = document.createElement('option');
                                        opt.value = slot.start;
                                        opt.textContent = `${slot.start} - ${slot.end}`;
                                        startTimeSelect.appendChild(opt);
                                    });
                                }
                                startTimeSelect.disabled = false;
                            });
                    }
                });

                calendar.render();
            });

            document.addEventListener('DOMContentLoaded', function() {
                const dateInput = document.getElementById('date');
                const startTimeSelect = document.getElementById('start_time');
                const durationSelect = document.getElementById('duration');
                const priceBox = document.getElementById('priceCalculation');
                const totalPriceEl = document.getElementById('totalPrice');
                const bookingForm = document.getElementById('bookingForm');
                const bookingMessage = document.getElementById('bookingMessage');
                const pricePerHour = {{ $space->price }};
                const vipPricePerHour = {{ $space->vip_price ?? $space->price }};
                const vipCheckbox = document.getElementById('vip_option');

                dateInput.addEventListener('change', function() {
                    const date = dateInput.value;
                    if (!date) return;
                    startTimeSelect.innerHTML = '<option>Chargement...</option>';
                    startTimeSelect.disabled = true;

                    fetch(`/spaces/{{ $space->id }}/available-times?date=${date}`)
                        .then(res => res.json())
                        .then(data => {
                            startTimeSelect.innerHTML = '';
                            if (!data || data.length === 0) {
                                startTimeSelect.innerHTML =
                                    '<option value="">Aucun créneau disponible</option>';
                            } else {
                                data.forEach(slot => {
                                    const opt = document.createElement('option');
                                    opt.value = slot.start;
                                    opt.textContent = `${slot.start} - ${slot.end}`;
                                    startTimeSelect.appendChild(opt);
                                });
                            }
                            startTimeSelect.disabled = false;
                        });
                });

                function updatePrice() {
                    const duration = parseInt(durationSelect.value) || 0;
                    if (duration > 0) {
                        const isVip = vipCheckbox && vipCheckbox.checked;
                        const currentPrice = isVip ? vipPricePerHour : pricePerHour;
                        const total = (currentPrice * duration).toFixed(2);

                        if (isVip) {
                            totalPriceEl.innerHTML = `${total}€ <span class="text-yellow-400 text-sm">🌟 VIP</span>`;
                        } else {
                            totalPriceEl.textContent = `${total}€`;
                        }

                        priceBox.classList.remove('hidden');
                    } else {
                        priceBox.classList.add('hidden');
                    }
                }
                durationSelect.addEventListener('change', updatePrice);
                if (vipCheckbox) {
                    vipCheckbox.addEventListener('change', updatePrice);
                }

                bookingForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const date = dateInput.value;
                    const startTime = startTimeSelect.value;
                    const duration = parseInt(durationSelect.value);
                    if (!date || !startTime || !duration) return;

                    const startDateTime = `${date} ${startTime}:00`;
                    const endDate = new Date(`${date}T${startTime}:00`);
                    endDate.setHours(endDate.getHours() + duration);
                    const endDateTime = `${date} ${String(endDate.getHours()).padStart(2, '0')}:00`;

                    const formData = new FormData(bookingForm);
                    formData.set('start_time', startDateTime);
                    formData.set('end_time', endDateTime);

                    fetch('{{ route('bookings.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            bookingMessage.classList.remove('hidden');
                            bookingMessage.textContent = data.message || 'Réservation enregistrée !';
                            bookingMessage.className = data.success ?
                                'mt-4 p-4 rounded-md bg-green-500 text-white' :
                                'mt-4 p-4 rounded-md bg-red-500 text-white';

                            if (data.success && data.payment_url) {
                                window.location.href = data.payment_url;
                            }
                        })
                        .catch(() => {
                            bookingMessage.classList.remove('hidden');
                            bookingMessage.textContent = 'Une erreur est survenue.';
                            bookingMessage.className = 'mt-4 p-4 rounded-md bg-red-500 text-white';
                        });
                });
            });
        </script>
    @endauth
</x-app-layout>
