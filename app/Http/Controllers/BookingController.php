<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BookingController extends Controller
{
    public function create()
    {
        $rooms = ['A-101', 'A-102', 'B-201', 'B-202'];

        return view('booking.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'kamar' => ['required', 'string', 'max:20'],
            'tanggal_masuk' => ['required', 'date'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:24'],
        ]);

        return redirect()
            ->route('booking.form')
            ->with('booking_summary', $validated);
    }
}