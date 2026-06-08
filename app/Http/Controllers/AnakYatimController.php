<?php

namespace App\Http\Controllers;

use App\Models\AnakYatim;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnakYatimController extends Controller
{
    // ── Auto-generate kode PSS-001, PSS-002, dst ────
    private function generateKode(): string
    {
        $last = AnakYatim::orderByDesc('id')->first();

        if (!$last) {
            return 'PSS-001';
        }

        // Ambil angka dari kode terakhir, misal PSS-012 → 12
        $lastNumber = (int) substr($last->kode, 4);
        $newNumber  = $lastNumber + 1;

        return 'PSS-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    public function index(Request $request)
    {
        $anakYatim = AnakYatim::query()
            ->when($request->search, fn($q, $s) =>
                $q->where('nama', 'like', "%$s%")
                  ->orWhere('kode', 'like', "%$s%")
            )
            ->orderBy('kode')
            ->paginate(15);

        return view('anak_yatim.index', compact('anakYatim'));
    }

    public function create()
    {
        $kodeBerikutnya = $this->generateKode();
        return view('anak_yatim.form', compact('kodeBerikutnya'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:150',
            'tanggal_lahir' => 'required|date',
            'mushola'       => 'required|string|max:150',
            'sekolah'       => 'nullable|string|max:150',
            'keterangan'    => 'nullable|string',
        ]);

        $data['kode']     = $this->generateKode();
        $data['qr_token'] = (string) Str::uuid();

        AnakYatim::create($data);

        return redirect()->route('anak-yatim.index')
            ->with('success', 'Anak yatim berhasil ditambahkan.');
    }

    public function show(AnakYatim $anakYatim)
    {
        $anakYatim->load('scanLogs');
        return view('anak_yatim.show', ['anak' => $anakYatim]);
    }

    public function edit(AnakYatim $anakYatim)
    {
        return view('anak_yatim.form', ['anak' => $anakYatim]);
    }

    public function update(Request $request, AnakYatim $anakYatim)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:150',
            'tanggal_lahir' => 'required|date',
            'mushola'       => 'required|string|max:150',
            'sekolah'       => 'nullable|string|max:150',
            'keterangan'    => 'nullable|string',
        ]);

        $anakYatim->update($data);

        return redirect()->route('anak-yatim.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(AnakYatim $anakYatim)
    {
        $anakYatim->scanLogs()->delete();
        $anakYatim->delete();

        return redirect()->route('anak-yatim.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function findByToken($token)
    {
        $anak = AnakYatim::where('qr_token', $token)->firstOrFail();
        return response()->json($anak);
    }
}