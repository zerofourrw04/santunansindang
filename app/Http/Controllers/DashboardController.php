<?php
// ============================================================
// DashboardController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\AnakYatim;
use App\Models\Donatur;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\ScanLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnak       = AnakYatim::count();
        $totalDonatur    = Donatur::count();
        $hadirHariIni    = ScanLog::whereDate('scanned_at', today())->distinct('anak_id')->count();
        $totalPemasukan  = Pemasukan::sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $saldo           = $totalPemasukan - $totalPengeluaran;

        $scanHariIni = ScanLog::with('anakYatim')->whereDate('scanned_at', today())->orderBy('scanned_at', 'desc')->get();
        $anakTerbaru     = AnakYatim::latest()->take(5)->get();
        $donaturTerbaru  = Donatur::latest()->take(5)->get();

        // Chart 6 bulan terakhir
        $months = collect(range(5, 0))->map(fn($i) => now()->subMonths($i));
        $chartLabels     = $months->map(fn($m) => $m->format('M Y'))->values();
        $chartPemasukan  = $months->map(fn($m) => Pemasukan::whereYear('tanggal', $m->year)->whereMonth('tanggal', $m->month)->sum('jumlah'))->values();
        $chartPengeluaran = $months->map(fn($m) => Pengeluaran::whereYear('tanggal', $m->year)->whereMonth('tanggal', $m->month)->sum('jumlah'))->values();

        return view('dashboard.index', compact(
            'totalAnak','totalDonatur','hadirHariIni',
            'totalPemasukan','totalPengeluaran','saldo',
            'scanHariIni','anakTerbaru','donaturTerbaru',
            'chartLabels','chartPemasukan','chartPengeluaran'
        ));
    }
}