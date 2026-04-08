<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $kegiatan = JadwalKegiatan::orderBy('tanggal_kegiatan')
            ->where('status', 'Belum')
            ->get()
            ->groupBy('tanggal_kegiatan');

        return view('pages.welcome', compact('kegiatan'));
    }
}
