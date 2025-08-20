<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;

class EmailTestController extends Controller
{
    public function index()
    {
        // Lire les logs d'email récents
        $logFile = storage_path('logs/laravel.log');
        $emails = [];
        
        if (file_exists($logFile)) {
            $content = file_get_contents($logFile);
            
            // Extraire les emails des logs
            preg_match_all('/\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\].*?Subject: (.*?)$/m', $content, $matches, PREG_SET_ORDER);
            
            foreach ($matches as $match) {
                $emails[] = [
                    'date' => $match[1],
                    'subject' => $match[2],
                ];
            }
            
            // Garder seulement les 10 derniers
            $emails = array_slice(array_reverse($emails), 0, 10);
        }
        
        return view('admin.emails', compact('emails'));
    }
    
    public function sendTest(Request $request)
    {
        try {
            $type = $request->get('type', 'simple');
            
            if ($type === 'booking') {
                $booking = Booking::with(['user', 'space'])->first();
                if ($booking) {
                    Mail::to($booking->user->email)->send(new BookingConfirmationMail($booking));
                    $message = "Email de confirmation de réservation envoyé à {$booking->user->email}";
                } else {
                    $message = "Aucune réservation trouvée pour le test";
                }
            } else {
                Mail::raw('Email de test envoyé depuis l\'interface admin', function ($message) {
                    $message->to(config('mail.from.address'))
                           ->subject('Test Email - Interface Admin');
                });
                $message = "Email de test simple envoyé";
            }
            
            return redirect()->back()->with('success', $message);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}
