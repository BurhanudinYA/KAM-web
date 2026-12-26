<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use Illuminate\Http\Request;

class AturanController extends Controller
{
    public function index()
    {
        $aturanList = Aturan::getAturan();

        return view('admin.aturan', compact('aturanList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isi_aturan' => 'required|string|max:2000',
        ]);

        Aturan::create([
            'isi_aturan' => $validated['isi_aturan'],
        ]);

        return redirect()
            ->route('admin.aturan')
            ->with('success', 'Aturan kos berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'isi_aturan' => 'required|string|max:2000',
        ]);

        Aturan::updateAturan($id, $validated['isi_aturan']);

        return redirect()
            ->route('admin.aturan')
            ->with('success', 'Aturan kos berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Aturan::where('id_aturan', $id)->delete();

        return redirect()
            ->route('admin.aturan')
            ->with('success', 'Aturan kos berhasil dihapus.');
    }
}
