@foreach ($bookings as $booking)
    <tr class="border-b border-[#6a5f4f]/20">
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
        <td class="px-6 py-4">{{ number_format($booking->total_price, 2) }}€</td>
        <td class="px-6 py-4">
            @if ($booking->payment_status === 'paid')
                <span class="px-2 py-1 bg-green-500 text-black rounded-lg">Payé</span>
            @elseif($booking->payment_status === 'pending')
                <span class="px-2 py-1 bg-yellow-500 text-black rounded-lg">En attente</span>
            @else
                <span class="px-2 py-1 bg-red-500 text-black rounded-lg">Annulé</span>
            @endif
        </td>
        <td class="px-6 py-4 flex space-x-2">
            <button onclick="updateBookingStatus({{ $booking->id }}, 'paid')"
                class="px-3 py-1 bg-green-500 rounded-lg hover:bg-green-600 text-white"
                title="Marquer comme payé">
                <i class="fas fa-check"></i>
            </button>
            <button onclick="updateBookingStatus({{ $booking->id }}, 'cancelled')"
                class="px-3 py-1 bg-red-500 rounded-lg hover:bg-red-600 text-white"
                title="Annuler">
                <i class="fas fa-times"></i>
            </button>
            <button onclick="deleteBooking({{ $booking->id }})"
                class="px-3 py-1 bg-gray-500 rounded-lg hover:bg-gray-600 text-white"
                title="Supprimer">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
@endforeach
