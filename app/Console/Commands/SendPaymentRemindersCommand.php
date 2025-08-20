<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReminderMail;
use App\Models\Booking;
use Carbon\Carbon;

class SendPaymentRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:send-payment-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send payment reminders for pending bookings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Searching for bookings with pending payments...');

        // Récupérer les réservations avec paiement en attente créées il y a plus de 1 heure
        $pendingBookings = Booking::with(['user', 'space'])
            ->where('payment_status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subHour())
            ->where('start_time', '>', Carbon::now()) // Seulement les réservations futures
            ->get();

        if ($pendingBookings->isEmpty()) {
            $this->info('No pending bookings found.');
            return 0;
        }

        $this->info("Found {$pendingBookings->count()} pending booking(s).");

        $successCount = 0;
        $errorCount = 0;

        foreach ($pendingBookings as $booking) {
            try {
                Mail::to($booking->user->email)->send(new PaymentReminderMail($booking));
                $this->info("✅ Reminder sent to {$booking->user->name} ({$booking->user->email}) for booking #{$booking->id}");
                $successCount++;
            } catch (\Exception $e) {
                $this->error("❌ Failed to send reminder for booking #{$booking->id}: " . $e->getMessage());
                $errorCount++;
            }
        }

        $this->info("\n📊 Summary:");
        $this->info("✅ Successfully sent: {$successCount}");
        if ($errorCount > 0) {
            $this->error("❌ Failed to send: {$errorCount}");
        }

        return $errorCount > 0 ? 1 : 0;
    }
}
