<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    public function index(Request $request)
    {
        $filterStatus = $request->query('status', 'semua');
        $keluhanList = Keluhan::getAllKeluhan($filterStatus);

        $semua = Keluhan::getAllKeluhan();
        $statistik = [
            'total'      => $semua->count(),
            'menunggu'   => $semua->where('status', 'menunggu')->count(),
            'ditanggapi' => $semua->where('status', 'ditanggapi')->count(),
            'selesai'    => $semua->where('status', 'selesai')->count(),
        ];

        return view('admin.keluhan', compact('keluhanList', 'statistik', 'filterStatus'));
    }

    public function tanggapi(Request $request, int $id)
    {
        $validated = $request->validate([
            'tanggapan' => 'required|string|max:2000',
            'status'    => 'required|in:menunggu,ditanggapi,selesai',
        ]);

        Keluhan::tanggapiKeluhan($id, $validated['tanggapan'], $validated['status']);

        return redirect()
            ->route('admin.keluhan')
            ->with('success', 'Tanggapan keluhan berhasil disimpan.');
    }
}
