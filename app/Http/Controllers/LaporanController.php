<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function getData(): array
    {
        $ringkasan   = DB::table('v_ringkasan_keuangan')->first();
        $pemasukan   = Pemasukan::with('donatur')->orderBy('tanggal')->get();
        $pengeluaran = Pengeluaran::orderBy('tanggal')->get();
        return compact('ringkasan', 'pemasukan', 'pengeluaran');
    }

    // Dipanggil oleh route laporan.index
    public function index()
    {
        return view('keuangan.laporan', $this->getData());
    }

    // Dipanggil oleh route laporan.pdf
    public function exportPdf()
    {
        $data = $this->getData();
        $pdf  = Pdf::loadView('keuangan.laporan-pdf', $data)->setPaper('a4');
        return $pdf->download('laporan-keuangan-' . now()->format('Ymd') . '.pdf');
    }
}