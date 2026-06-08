<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    public $timestamps = false;
    protected $table   = 'scan_log'; // ← ubah ke 'scan_log'
    protected $fillable = ['anak_id', 'scanned_at', 'keterangan'];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function anakYatim()
    {
        return $this->belongsTo(AnakYatim::class, 'anak_id');
    }
}
