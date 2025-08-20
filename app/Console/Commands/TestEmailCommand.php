<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {--booking-id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email sending functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing email configuration...');

        try {
            if ($bookingId = $this->option('booking-id')) {
                // Test avec une réservation spécifique
                $booking = Booking::with(['user', 'space'])->find($bookingId);
                
                if (!$booking) {
                    $this->error("Booking with ID {$bookingId} not found.");
                    return 1;
                }

                Mail::to($booking->user->email)->send(new BookingConfirmationMail($booking));
                $this->info("Booking confirmation email sent to {$booking->user->email}");
            } else {
                // Test simple
                Mail::raw('Ceci est un test d\'email depuis votre application CoWorking Space.', function ($message) {
                    $message->to(config('mail.from.address'))
                           ->subject('Test Email - CoWorking Space');
                });
                
                $this->info('Test email sent to ' . config('mail.from.address'));
            }

            $this->info('✅ Email sent successfully!');
            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Email sending failed: ' . $e->getMessage());
            return 1;
        }
    }
}
