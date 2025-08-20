@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-lg text-center">
        <!-- Icon -->
        <div class="flex justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-16 w-16 text-green-500" 
                 fill="none" 
                 viewBox="0 0 24 24" 
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z" />
            </svg>
        </div>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-800 mb-2">✅ Paiement Réussi !</h1>

        <!-- Message -->
        <p class="text-gray-600 mb-6">
            Merci pour votre paiement. Votre réservation <span class="font-semibold">#{{ $booking->id ?? '---' }}</span> 
            a bien été confirmée.
        </p>

        <!-- Booking details -->
        <div class="bg-gray-50 border rounded-lg p-4 text-left mb-6">
            <p><span class="font-semibold">Espace :</span> {{ $booking->space->name ?? 'N/A' }}</p>
            <p><span class="font-semibold">Date début :</span> {{ $booking->start_time ?? '' }}</p>
            <p><span class="font-semibold">Date fin :</span> {{ $booking->end_time ?? '' }}</p>
        </div>

        <!-- Button -->
        <a href="{{ route('dashboard') }}" 
           class="inline-block bg-green-500 text-white px-6 py-2 rounded-lg shadow hover:bg-green-600 transition">
            Retour au Dashboard
        </a>
    </div>
</div>
@endsection
