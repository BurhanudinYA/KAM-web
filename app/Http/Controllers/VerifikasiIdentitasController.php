<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerifikasiIdentitasController extends Controller
{
    public function index()
    {
        $step1 = session('booking_step1', [
            'nama_kamar'      => 'Kamar A1 Deluxe',
            'harga_per_bulan' => 2700000,
        ]);
        $step2 = session('booking_step2', []);

        return view('verifikasi-identitas', compact('step1', 'step2'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'           => 'required|string|min:16|max:20',
            'pekerjaan'     => 'required|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'foto_ktp'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        session(['booking_step2' => $validated]);

        return redirect('/kontak-darurat')->with('success', 'Identitas berhasil disimpan.');
    }
}