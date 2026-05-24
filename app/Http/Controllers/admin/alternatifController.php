<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\alternatif;

class AlternatifController extends Controller
{
    public function index()
    {
        $data = alternatif::all();
        return view('admin.alternatif.index', compact('data'));
    }

    public function create()
    {
        return view('admin.alternatif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'harga' => 'nullable|numeric',
        ]);

        alternatif::create($request->only(['nama', 'deskripsi', 'alamat', 'harga']));

        return redirect()->route('alternatif.index')->with('success', 'alternatif berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alternatif = alternatif::findOrFail($id);
        return view('admin.alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'harga' => 'nullable|numeric',
        ]);

        $alternatif = alternatif::findOrFail($id);
        $alternatif->update($request->only(['nama', 'deskripsi', 'alamat', 'harga']));

        return redirect()->route('alternatif.index')->with('success', 'alternatif berhasil diperbarui');
    }

    public function destroy($id)
    {
        $alternatif = alternatif::findOrFail($id);
        $alternatif->delete();

        return redirect()->route('alternatif.index')->with('success', 'alternatif berhasil dihapus');
    }
}
