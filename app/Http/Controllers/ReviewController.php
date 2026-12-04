<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->review) {
            return redirect()->back()->with('error', 'Вы уже оставили отзыв по этой заявке.');
        }
        Review::create([
            'user_id' => auth()->id(),
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);
        return redirect()->route('dashboard')->with('success', 'Спасибо за ваш отзыв!');
    }
}
