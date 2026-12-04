<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'room', 'paymentMethod'])->latest()->get();
        return view('admin.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:Мероприятие назначено,Мероприятие завершено',
        ]);
        $booking->status = $validated['status'];
        $booking->save();

        return redirect()->back()->with('success', 'Статус заявки успешно изменен на: ' . $booking->status);
    }
}
