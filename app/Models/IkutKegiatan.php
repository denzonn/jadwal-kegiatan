<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IkutKegiatan extends Model
{
    protected $table = 'ikut_kegiatan';

    protected $fillable = [
        'pengurus_id',
        'jadwal_kegiatan_id',
    ];

    public function pengurus()
    {
        return $this->belongsTo(Pengurus::class, 'pengurus_id');
    }

    public function jadwalKegiatan()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'jadwal_kegiatan_id');
    }
}
