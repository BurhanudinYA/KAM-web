<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller {
    public function index(Request $request) {
        $query = Kamar::query();

        if ($request->filled('min')) {
            $query->where('harga', '>=', (float) $request->min);
        }

        if ($request->filled('max')) {
            $query->where('harga', '<=', (float) $request->max);
        }

        if ($request->filled('status') && is_array($request->status)) {
            $query->whereIn('status', $request->status);
        }

        $daftarKamar = $query->orderBy('nomor_kamar')->get();

        return view('kamar.index', compact('daftarKamar'));
    }

    public function show($id) {
        $kamar = Kamar::findOrFail($id);
        $aturanKos = Aturan::all();

        return view('kamar.show', compact('kamar', 'aturanKos'));
    }

    public function cekStatusKamar($id) {
        $kamar = Kamar::findOrFail($id);

        return response()->json([
            'idKamar' => $kamar->id_Kamar,
            'status' => $kamar->status,
        ]);
    }

    public function getFotoKamar($id) {
        $kamar = Kamar::findOrFail($id);

        return response()->json([
            'idKamar' => $kamar->id_Kamar,
            'foto' => $kamar->foto ? [$kamar->foto] : [],
        ]);
    }
}
