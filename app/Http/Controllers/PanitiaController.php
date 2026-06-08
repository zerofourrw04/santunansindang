<?php

namespace App\Http\Controllers;

use App\Models\Panitia;
use Illuminate\Http\Request;

class PanitiaController extends Controller
{
    public function index()
    {
        $panitia = Panitia::orderBy('nama')->get();
        return view('panitia.index', compact('panitia'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'  => 'required|string|max:150',
            'seksi' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $data['no_hp'] = $request->filled('no_hp') ? $request->no_hp : null;

        Panitia::create($data);

        return redirect()->route('panitia.index')
            ->with('success', 'Panitia berhasil ditambahkan.');
    }

    public function update(Request $request, Panitia $panitia)
    {
        $data = $request->validate([
            'nama'  => 'required|string|max:150',
            'seksi' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $data['no_hp'] = $request->filled('no_hp') ? $request->no_hp : null;

        $panitia->update($data);

        return redirect()->route('panitia.index')
            ->with('success', 'Data panitia berhasil diperbarui.');
    }

    public function destroy(Panitia $panitia)
    {
        $panitia->delete();

        return redirect()->route('panitia.index')
            ->with('success', 'Panitia berhasil dihapus.');
    }
}