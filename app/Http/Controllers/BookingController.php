<?php
namespace App\Http\Controllers;

use App\Mail\BookingConfirmationMail;
use App\Mail\ContactMail;
use App\Mail\PaymentReminderMail;
use App\Models\Booking;
use App\Models\Space;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'space_id' => 'required|exists:spaces,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'vip_option' => 'nullable|boolean',
        ]);

        $space = Space::findOrFail($validated['space_id']);

        // Vérifier les conflits de réservation
        $conflict = Booking::where('space_id', $validated['space_id'])
            ->where(function($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                      ->orWhere(function($q) use ($validated) {
                          $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                      });
            })
            ->whereIn('payment_status', ['paid', 'pending'])
            ->exists();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'Ce créneau est déjà réservé.'
            ]);
        }

        // Calculer le prix selon l'option VIP
        $isVip = $validated['vip_option'] ?? false;
        $hourlyRate = $space->getEffectivePrice($isVip);
        $hours = Carbon::parse($validated['start_time'])->diffInHours(Carbon::parse($validated['end_time']));
        $totalPrice = $hourlyRate * $hours;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'space_id' => $validated['space_id'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'total_price' => $totalPrice,
            'is_vip' => $isVip,
            'vip_services_used' => $isVip ? $space->getVipServicesList() : null,
            'payment_status' => 'pending',
        ]);
        

        // Charger les relations nécessaires pour l'email
        $booking->load(['user', 'space']);

        // Mettre à jour la disponibilité de l'espace
        $booking->space->updateAvailability();

        // Envoyer l'email de confirmation de réservation
        try {
            Mail::to($booking->user->email)->send(new BookingConfirmationMail($booking));
            // Mail::to('azaalamimad2020@gmail.com')->send(new BookingConfirmationMail($booking));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email confirmation: ' . $e->getMessage());
            // Ne pas faire échouer la réservation si l'email ne peut pas être envoyé
        }

        return response()->json([
            'success' => true,
            'message' => 'Réservation créée avec succès !',
            'payment_url' => route('payment.checkout', ['booking' => $booking->id])
        ]);

    }

    public function getAvailableSlots(Request $request, Space $space)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today'
        ]);

        try {
            $date = Carbon::parse($request->date);

            // Récupère tous les créneaux réservés pour cette date
            $bookings = $space->bookings()
                ->whereDate('start_time', $date)
                ->get(); // Avec les casts, start_time et end_time sont Carbon

            $startHour = 9;
            $endHour = 18;
            $availableSlots = [];

            for ($hour = $startHour; $hour < $endHour; $hour++) {
                $slotStart = $date->copy()->setTime($hour, 0);
                $slotEnd = $date->copy()->setTime($hour + 1, 0);

                $isAvailable = true;

                foreach ($bookings as $booking) {
                    if ($slotStart < $booking->end_time && $slotEnd > $booking->start_time) {
                        $isAvailable = false;
                        break;
                    }
                }

                if ($isAvailable) {
                    $availableSlots[] = [
                        'start' => $slotStart->format('H:i'),
                        'end' => $slotEnd->format('H:i')
                    ];
                }
            }

            return response()->json($availableSlots);

        } catch (\Exception $e) {
            \Log::error('Error in getAvailableSlots: '.$e->getMessage());
            return response()->json([], 500);
        }
    }
}
