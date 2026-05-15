<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MobilAdminController extends Controller
{
    public function index()
    {
        $mobils = Mobil::latest()->get();
        return view('admin.mobil.index', compact('mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'tipe'      => 'required|string|max:255',
            'icon'      => 'nullable|string|max:10',
            'kursi'     => 'required|integer|min:1',
            'transmisi' => 'required|string|max:50',
            'harga'     => 'required|numeric|min:0',
            'kota'      => 'nullable|string|max:100',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('nama', 'tipe', 'kursi', 'transmisi', 'harga', 'kota');
        $data['icon'] = $request->input('icon') ?: '🚗';

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mobils', 'public');
        }

        Mobil::create($data);

        return back()->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'tipe'      => 'required|string|max:255',
            'icon'      => 'nullable|string|max:10',
            'kursi'     => 'required|integer|min:1',
            'transmisi' => 'required|string|max:50',
            'harga'     => 'required|numeric|min:0',
            'kota'      => 'nullable|string|max:100',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $mobil = Mobil::findOrFail($id);
        $data  = $request->only('nama', 'tipe', 'kursi', 'transmisi', 'harga', 'kota');
        $data['icon'] = $request->input('icon') ?: '🚗';

        if ($request->hasFile('foto')) {
            if ($mobil->foto) {
                Storage::disk('public')->delete($mobil->foto);
            }
            $data['foto'] = $request->file('foto')->store('mobils', 'public');
        }

        $mobil->update($data);

        return back()->with('success', 'Mobil berhasil diupdate!');
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);

        if ($mobil->foto) {
            Storage::disk('public')->delete($mobil->foto);
        }

        $mobil->delete();

        return back()->with('success', 'Mobil berhasil dihapus!');
    }
}