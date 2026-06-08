<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use Illuminate\Http\Request;

class DonaturController extends Controller
{
    public function index()
    {
        $donatur     = Donatur::latest('tanggal')->paginate(20);
        $totalDonasi = Donatur::sum('jumlah');

        return view('donatur.index', compact('donatur', 'totalDonasi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:150',
            'jumlah'     => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'tanggal'    => 'required|date',
        ]);

        Donatur::create($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil ditambahkan.');
    }

    // ← tambah ini untuk AJAX dari modal pemasukan
    public function storeAjax(Request $request)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:150',
            'jumlah'     => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'tanggal'    => 'required|date',
        ]);

        $donatur = Donatur::create($data);

        return response()->json([
            'success' => true,
            'donatur' => $donatur,
        ]);
    }

    public function update(Request $request, Donatur $donatur)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:150',
            'jumlah'     => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'tanggal'    => 'required|date',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    public function destroy(Donatur $donatur)
    {
        $donatur->delete();

        return redirect()->route('donatur.index')
            ->with('success', 'Donatur berhasil dihapus.');
    }
}