<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\PaymentMethod;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $rooms = Room::all();
        $paymentMethods = PaymentMethod::all();

        return view('booking.create', compact('rooms', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date|after:now',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $validated['room_id'],
            'start_date' => $validated['start_date'],
            'payment_method_id' => $validated['payment_method_id'],
            'status' => 'Новая',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка успешно создана и отправлена на согласование!');
    }
}
