<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    protected $table = 'pengurus';

    protected $fillable = [
        'nama',
        'jabatan',
    ];

    public function sambutan()
    {
        return $this->hasMany(JadwalKegiatan::class, 'is_sambutan');
    }
}
