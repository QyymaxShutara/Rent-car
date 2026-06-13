<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\pelanggan as PelangganModel;

class Pelanggan extends Controller
{
    public function index(): View
    {
        $pelanggan = PelangganModel::all();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create(): View
    {
        return view('pelanggan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pelanggan,email',
            'password' => 'required|string|min:6',
            'KTP' => 'required|string|max:255|unique:pelanggan,KTP',
            'alamat' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:255',
        ]);

        // Map request input with space to match fillable
        $data = $request->all();
        if ($request->has('nomor_telepon')) {
            $data['nomor telepon'] = $request->input('nomor_telepon');
        }

        PelangganModel::create($data);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function destroy(string $id): RedirectResponse
    {
        $pelanggan = PelangganModel::findOrFail($id);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus');
    }

    public function edit(string $id): View
    {
        $pelanggan = PelangganModel::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pelanggan,email,' . $id,
            'KTP' => 'required|string|max:255|unique:pelanggan,KTP,' . $id,
            'alamat' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:255',
        ]);

        $pelanggan = PelangganModel::findOrFail($id);
        
        $data = $request->all();
        if ($request->has('nomor_telepon')) {
            $data['nomor telepon'] = $request->input('nomor_telepon');
        }

        $pelanggan->update($data);
    
        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diubah');
    }
}

    