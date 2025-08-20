<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingCompletedMail;
use App\Mail\BookingCancelledMail;
use App\Models\Booking;
use Carbon\Carbon;

class CheckBookingStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:check-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check booking status and send appropriate emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Vérification du statut des réservations...');

        // 1. Réservations terminées avec succès (payées et dans le passé)
        // Pour éviter les doublons, on prend seulement les réservations récentes
        $completedBookings = Booking::with(['user', 'space'])
            ->where('payment_status', 'paid')
            ->where('end_time', '<', Carbon::now())
            ->where('end_time', '>', Carbon::now()->subDays(7)) // Dernière semaine seulement
            ->get();

        // 2. Réservations annulées récentes
        $cancelledBookings = Booking::with(['user', 'space'])
            ->where('payment_status', 'cancelled')
            ->where('updated_at', '>', Carbon::now()->subDays(1)) // Annulées dans les dernières 24h
            ->get();

        $completedCount = 0;
        $cancelledCount = 0;

        // Traiter les réservations terminées
        foreach ($completedBookings as $booking) {
            try {
                Mail::to($booking->user->email)->send(new BookingCompletedMail($booking));

                $this->info("✅ Email de réussite envoyé à {$booking->user->name} pour la réservation #{$booking->id}");
                $this->info("   📅 Période: " . $booking->start_time->format('d/m/Y H:i') . " - " . $booking->end_time->format('H:i'));
                $completedCount++;

            } catch (\Exception $e) {
                $this->error("❌ Erreur envoi email réussite pour réservation #{$booking->id}: " . $e->getMessage());
            }
        }

        // Traiter les réservations annulées
        foreach ($cancelledBookings as $booking) {
            try {
                Mail::to($booking->user->email)->send(new BookingCancelledMail($booking));

                $this->info("✅ Email d'annulation envoyé à {$booking->user->name} pour la réservation #{$booking->id}");
                $this->info("   📅 Période: " . $booking->start_time->format('d/m/Y H:i') . " - " . $booking->end_time->format('H:i'));
                $cancelledCount++;

            } catch (\Exception $e) {
                $this->error("❌ Erreur envoi email annulation pour réservation #{$booking->id}: " . $e->getMessage());
            }
        }

        $this->info("\n📊 RÉSUMÉ:");
        $this->info("✅ Emails de réussite envoyés: {$completedCount}");
        $this->info("❌ Emails d'annulation envoyés: {$cancelledCount}");
        $this->info("📧 Total emails envoyés: " . ($completedCount + $cancelledCount));

        if ($completedCount + $cancelledCount === 0) {
            $this->info("ℹ️  Aucun email à envoyer pour le moment.");
        }

        return 0;
    }
}
