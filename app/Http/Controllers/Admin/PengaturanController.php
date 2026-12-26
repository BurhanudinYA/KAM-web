<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $adminList = Admin::orderBy('id_admin')->get();

        return view('admin.pengaturan', compact('adminList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:admin,username',
            'email'    => 'required|email|max:100|unique:admin,email',
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        Admin::tambahUser($validated);

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => "required|string|max:50|unique:admin,username,{$id},id_admin",
            'email'    => "required|email|max:100|unique:admin,email,{$id},id_admin",
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        Admin::updateAkses($id, $validated);

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Admin::hapusUser($id);

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
