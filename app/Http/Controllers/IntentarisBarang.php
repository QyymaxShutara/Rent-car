<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\inventarisbarang as InventarisModel;

class IntentarisBarang extends Controller
{
    public function index(): View
    {
        $inventaris = InventarisModel::all();
        return view('inventaris.index', compact('inventaris'));
    }

    public function create(): View
    {
        return view('inventaris.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'jenis_iphone' => 'required|string|max:255',
            'ketersediaan' => 'required|string|max:255',
            'kondisi_barang' => 'required|string|max:255',
        ]);

        InventarisModel::create([
            'jenis Iphone' => $request->input('jenis_iphone'),
            'ketersediaan' => $request->input('ketersediaan'),
            'kondisi barang' => $request->input('kondisi_barang'),
        ]);

        return redirect()->route('inventaris.index')
            ->with('success', 'Barang inventaris berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $item = InventarisModel::findOrFail($id);
        return view('inventaris.edit', compact('item'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'jenis_iphone' => 'required|string|max:255',
            'ketersediaan' => 'required|string|max:255',
            'kondisi_barang' => 'required|string|max:255',
        ]);

        $item = InventarisModel::findOrFail($id);
        $item->update([
            'jenis Iphone' => $request->input('jenis_iphone'),
            'ketersediaan' => $request->input('ketersediaan'),
            'kondisi barang' => $request->input('kondisi_barang'),
        ]);

        return redirect()->route('inventaris.index')
            ->with('success', 'Barang inventaris berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $item = InventarisModel::findOrFail($id);
        $item->delete();

        return redirect()->route('inventaris.index')
            ->with('success', 'Barang inventaris berhasil dihapus.');
    }
}

