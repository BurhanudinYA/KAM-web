<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Informasi;
use App\Models\Kamar;

class HomeController extends Controller
{
    public function index()
    {
        $informasi = Informasi::first();
        $fasilitas = Fasilitas::all();
        $kamar = Kamar::orderBy('harga')->get();

        return view('home', compact('informasi', 'fasilitas', 'kamar'));
    }
}
