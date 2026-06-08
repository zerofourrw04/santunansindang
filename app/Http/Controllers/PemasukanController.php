<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Donatur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemasukanController extends Controller
{
    public function index()
    {
        $pemasukan      = Pemasukan::with('donatur')->latest('tanggal')->paginate(20);
        $totalPemasukan = Pemasukan::sum('jumlah');
        $donaturList    = Donatur::orderBy('nama')->get();

        return view('keuangan.pemasukan-index', compact('pemasukan', 'totalPemasukan', 'donaturList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'uraian'     => 'required|string|max:255',
            'jumlah'     => 'required|numeric|min:0',
            'donatur_id' => 'nullable|exists:donatur,id',
            'tanggal'    => 'required|date',
        ]);

        Pemasukan::create($data);

        return redirect()->route('pemasukan.index')
            ->with('success', 'Data pemasukan berhasil ditambahkan.');
    }

    public function update(Request $request, Pemasukan $pemasukan)
    {
        $data = $request->validate([
            'uraian'     => 'required|string|max:255',
            'jumlah'     => 'required|numeric|min:0',
            'donatur_id' => 'nullable|exists:donatur,id',
            'tanggal'    => 'required|date',
        ]);

        $pemasukan->update($data);

        return redirect()->route('pemasukan.index')
            ->with('success', 'Data pemasukan berhasil diperbarui.');
    }

    public function destroy(Pemasukan $pemasukan)
    {
        $pemasukan->delete();

        return redirect()->route('pemasukan.index')
            ->with('success', 'Data pemasukan berhasil dihapus.');
    }

    public function ringkasan()
    {
        $result = DB::selectOne('SELECT * FROM v_ringkasan_keuangan');
        return response()->json($result);
    }
}