<?php

namespace App\Http\Controllers;

use App\Models\AnakYatim;
use App\Models\ScanLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScanController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $anak = AnakYatim::where('qr_token', $request->qr_token)->firstOrFail();

        $log = ScanLog::create([
            'anak_id'    => $anak->id,
            'scanned_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Scan berhasil',
            'anak'    => $anak,
            'log'     => $log,
        ]);
    }

    public function today()
    {
        $logs = ScanLog::with('anakYatim')
            ->whereDate('scanned_at', today())
            ->latest('scanned_at')
            ->get();

        return response()->json($logs);
    }

    public function history()
    {
        $logs = ScanLog::with('anakYatim')
            ->latest('scanned_at')
            ->paginate(50);

        return response()->json($logs);
    }
}