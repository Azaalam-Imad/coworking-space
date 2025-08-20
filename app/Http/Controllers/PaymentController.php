<?php

namespace App\Http\Controllers;

use App\Mail\BookingCompletedMail;
use App\Models\Booking;
use App\Models\Space;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class PaymentController extends Controller
{
    
    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, "Vous n'êtes pas autorisé à voir ces informations.");
        }

        return view('payment.show', [
            'booking' => $booking,
            'payment' => $booking->payment
        ]);
    }

   
    public function checkout(Booking $booking)
    {
        Stripe::setApiKey(config('stripe.sk'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => "Booking #" . $booking->id,
                        'description' => "Réservation pour l'espace " . $booking->space->name,
                    ],
                    'unit_amount' => $booking->total_price * 100, 
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => url('payment.success' . $booking->id),
            'cancel_url'  => url('payment.success' . $booking->id),

        ]);

        return redirect()->away($session->url);
    }

    /**
     * Handle successful payment
     */
    public function success(Booking $booking)
    {

        // if ($booking->user_id !== Auth::id()) {
        //     abort(403);
        // }

        if ($booking->payment_status !== 'paid') {
            $booking->update(['payment_status' => 'paid']);

            // Charger les relations nécessaires pour l'email
            $booking->load(['user', 'space']);

            try {
                Mail::to('azaalamimad2020@gmail.com')->send(new BookingCompletedMail($booking));
            } catch (\Exception $e) {
                \Log::error('Erreur envoi email confirmation paiement: ' . $e->getMessage());
            }
        }
        
        $spaces = Space::paginate(6);

        return view('dashboard', [
            'booking' => $booking,
            'spaces' => $spaces
        ]);
    }

    /**
     * Handle canceled payment
     */
    public function cancel(Booking $booking)
    {
        return view('payment.cancel', ['booking' => $booking]);
    }
}
