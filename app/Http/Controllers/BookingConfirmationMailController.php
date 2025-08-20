<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Mail;

class BookingConfirmationMailController extends Controller
{
    public function send(Request $request)
    {
       
        $booking1 = Booking::find($request->id);
        Mail::to($booking1->user->email)->send(new BookingConfirmationMail($booking1));
        return back();
    }
}
