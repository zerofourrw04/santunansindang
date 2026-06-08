<?php

namespace App\Http\Controllers;

use App\Models\ScanLog;
use App\Models\AnakYatim;
use Illuminate\Http\Request;

class ScanLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ScanLog::with('anakYatim')
            ->orderBy('scanned_at', 'desc');

        if ($request->tanggal) {
            $query->whereDate('scanned_at', $request->tanggal);
        } else {
            $query->whereDate('scanned_at', today());
        }

        $scanLogs     = $query->paginate(20);
        $hadirHariIni = ScanLog::whereDate('scanned_at', today())->count();
        $totalScan    = ScanLog::count();
        $totalAnak    = AnakYatim::count();
        $belumHadir   = AnakYatim::whereDoesntHave('scanLogs', function ($q) {
                            $q->whereDate('scanned_at', today());
                        })->get();

        return view('scan-log.index', compact(
            'scanLogs',
            'hadirHariIni',
            'totalScan',
            'totalAnak',
            'belumHadir',
        ));
    }

    public function destroy(ScanLog $scanLog)
    {
        $scanLog->delete();
        return redirect()->route('scan-log.index')
            ->with('success', 'Log scan berhasil dihapus.');
    }
}