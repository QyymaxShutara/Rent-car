<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\transaksipenyewaan as TransaksiModel;

class TransaksiPenyewaan extends Controller
{
    public function index(): View
    {
        $transaksipenyewaan = TransaksiModel::all();
        return view('user.index', compact('transaksipenyewaan'));
    }

    public function create(): View
    {
        return view('user.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'penyewa' => 'required|string|max:255',
            'tanggal_sewa' => 'required|date',
            'durasi_sewa' => 'required|string|max:255',
            'pembayaran' => 'required|in:lunas,belum lunas,menyicil',
        ]);

        $data = [
            'penyewa' => $request->input('penyewa'),
            'tanggal sewa' => $request->input('tanggal_sewa'),
            'durasi sewa' => $request->input('durasi_sewa'),
            'pembayaran' => $request->input('pembayaran'),
        ];

        TransaksiModel::create($data);

        return redirect()->route('transaksi.index') // Redirect to index instead of welcome for admin CRUD consistency
            ->with('success', 'Transaksi penyewaan berhasil ditambahkan');
    }

    public function edit(string $id): View
    {
        $transaksipenyewaan = TransaksiModel::findOrFail($id);
        return view('user.edit', compact('transaksipenyewaan'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'penyewa' => 'required|string|max:255',
            'tanggal_sewa' => 'required|date',
            'durasi_sewa' => 'required|string|max:255',
            'pembayaran' => 'required|in:lunas,belum lunas,menyicil',
        ]);

        $trx = TransaksiModel::findOrFail($id);
        $trx->update([
            'penyewa' => $request->input('penyewa'),
            'tanggal sewa' => $request->input('tanggal_sewa'),
            'durasi sewa' => $request->input('durasi_sewa'),
            'pembayaran' => $request->input('pembayaran'),
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi penyewaan berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $trx = TransaksiModel::findOrFail($id);
        $trx->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi penyewaan berhasil dihapus.');
    }
}




