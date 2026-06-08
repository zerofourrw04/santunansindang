<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AnakYatim extends Model
{
    protected $table = 'anak_yatim';

    protected $fillable = [
        'kode', 'nama', 'tanggal_lahir', 'mushola',
        'sekolah', 'keterangan', 'qr_token',
    ];

    protected $appends = ['umur'];

    // Kolom umur dihitung otomatis dari tanggal_lahir
    public function getUmurAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    public function scanLogs()
    {
        return $this->hasMany(ScanLog::class, 'anak_id');
    }
}