<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKegiatan extends Model
{
    protected $table = 'jadwal_kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'tanggal_kegiatan',
        'status',
        'is_sambutan',
    ];

    public function sambutan()
    {
        return $this->belongsTo(Pengurus::class, 'is_sambutan');
    }

    public function ikutKegiatan()
    {
        return $this->hasMany(IkutKegiatan::class, 'jadwal_kegiatan_id');
    }
}
