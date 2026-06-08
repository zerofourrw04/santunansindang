<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluaran      = Pengeluaran::latest('tanggal')->paginate(20);
        $totalPengeluaran = Pengeluaran::sum('jumlah');

        return view('keuangan.pengeluaran-index', compact('pengeluaran', 'totalPengeluaran'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'uraian'  => 'required|string|max:255',
            'jumlah'  => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        Pengeluaran::create($data);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $data = $request->validate([
            'uraian'  => 'required|string|max:255',
            'jumlah'  => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $pengeluaran->update($data);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}