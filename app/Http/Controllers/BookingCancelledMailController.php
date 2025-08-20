<?php

namespace App\Http\Controllers;

use App\Mail\BookingCancelledMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Mail;

class BookingCancelledMailController extends Controller
{
    public function send(Request $request)
    {
        $booking1 = Booking::find($request->id);
        Mail::to($booking1->user->email)->send(new BookingCancelledMail($booking1));
        return back();
    }
}
