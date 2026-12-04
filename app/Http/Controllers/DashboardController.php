<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $bookings = $user->bookings()->with(['room', 'paymentMethod'])->latest()->get();

        return view('dashboard.index', compact('bookings'));
    }
}
