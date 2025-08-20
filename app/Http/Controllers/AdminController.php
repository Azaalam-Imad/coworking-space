<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingCompletedMail;
use App\Mail\BookingCancelledMail;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with bookings and spaces
     */
    public function index()
    {
        // Get all bookings with related data (15 par page)
        $bookings = Booking::with(['user', 'space', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(15, ['*'], 'bookings_page');

        // Get all spaces with pagination (10 par page)
        $spaces = Space::orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'spaces_page');

        // Get all users
        $users = User::all();

        // Get all spaces and bookings for filter counters (without pagination)
        $allSpaces = Space::all();
        $allBookings = Booking::all();

        // Statistics
        $totalBookings = Booking::count();
        $pendingPayments = Booking::where('payment_status', 'pending')->count();
        $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');

        return view('admin.dashboard', compact('bookings', 'spaces', 'users', 'allSpaces', 'allBookings', 'totalBookings', 'pendingPayments', 'totalRevenue'));
    }

    /**
     * Filter bookings by various criteria
     */
    public function filterBookings(Request $request)
    {
        $query = Booking::with(['user', 'space', 'payment']);

        // Filter by space
        if ($request->filled('space_id')) {
            $query->where('space_id', $request->space_id);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('start_time', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('start_time', '<=', $request->end_date);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'bookings' => $bookings,
            'html' => view('admin.partials.bookings-table', compact('bookings'))->render()
        ]);
    }

    /**
     * Update booking payment status
     */
    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::with(['user', 'space'])->find($id);
        $oldStatus = $booking->payment_status;
        $newStatus = $request->payment_status;

        $booking->update([
            'payment_status' => $newStatus
        ]);

        // Mettre à jour la disponibilité de l'espace
        $booking->space->updateAvailability();

        // Envoyer l'email approprié selon le nouveau statut

        try {
                             Mail::to('azaalamimad2020@gmail.com')->send(new BookingCancelledMail($booking));

            if ($newStatus == 'cancelled' ) {
                // Réservation annulée → Email d'annulation
                Mail::to($booking->user->email)->send(new BookingCancelledMail($booking));
                $emailMessage = "Email d'annulation envoyé à {$booking->user->email}";

            } elseif ($newStatus == 'pending' && Carbon::parse($booking->end_time)->lt(Carbon::now())) {
                // Réservation payée et terminée → Email de réussite
                Mail::to($booking->user->email)->send(new BookingCompletedMail($booking));
                $emailMessage = "Email de réussite envoyé à {$booking->user->email}";

            } else {
                $emailMessage = "Aucun email envoyé (statut: {$newStatus})";
            }

        } catch (\Exception $e) {
            \Log::error('Erreur envoi email changement statut: ' . $e->getMessage());
            $emailMessage = "Erreur lors de l'envoi de l'email";
        }

        return response()->json([
            'success' => true,
            'message' => "Statut mis à jour avec succès. {$emailMessage}"
        ]);
    }

    /**
     * Delete a booking
     */
    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $space = $booking->space; // Garder la référence avant suppression
        $booking->delete();

        // Mettre à jour la disponibilité de l'espace après suppression
        $space->updateAvailability();

        return response()->json([
            'success' => true,
            'message' => 'Réservation supprimée avec succès.'
        ]);
    }
}
