<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $table = 'pemasukan';

    protected $fillable = ['uraian', 'jumlah', 'donatur_id', 'tanggal'];

    protected $casts = [
        'jumlah'  => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function donatur()
    {
        return $this->belongsTo(Donatur::class);
    }
}