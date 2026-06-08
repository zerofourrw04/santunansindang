<?php

namespace App\Http\Controllers;
 
use App\Models\AnakYatim;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
 
class QrCodeController extends Controller
{
    public function index()
    {
        $anakYatim = AnakYatim::orderBy('kode')->get();
        return view('qrcode.index', compact('anakYatim'));
    }
 
    public function show(AnakYatim $anakYatim)
    {
        return view('qrcode.show', ['anak' => $anakYatim]);
    }
 
    public function pdf()
    {
        $anakYatim = AnakYatim::orderBy('kode')->get();
 
        // Generate QR base64 untuk setiap anak
        $qrImages = $anakYatim->mapWithKeys(function ($anak) {
            $url = route('api.scan') . '?token=' . $anak->qr_token;
            $svg = QrCode::size(150)->errorCorrection('H')->generate($url);
            return [$anak->id => base64_encode($svg)];
        });
 
        $pdf = Pdf::loadView('qrcode.pdf', compact('anakYatim', 'qrImages'))
            ->setPaper('a4');
 
        return $pdf->download('qrcode-anak-yatim.pdf');
    }
}
 