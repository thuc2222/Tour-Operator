<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Company;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function print($id)
    {
        $booking = Booking::with(['customer', 'tourDate.tourProgram'])->findOrFail($id);
        if (empty($booking->customer_name) && $booking->customer) {
            $booking->customer_name = $booking->customer->full_name;
        }
        if (empty($booking->customer_phone) && $booking->customer) {
            $booking->customer_phone = $booking->customer->phone;
        }
        if (empty($booking->customer_email) && $booking->customer) {
            $booking->customer_email = $booking->customer->email;
        }
        $company = null;
        try {
            $company = Company::first();
        } catch (\Exception $e) {
            // ...
        }

        return view('bookings.print', compact('booking', 'company'));
    }
}