<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $page = $request->page ?? 1;
            $limit = $page == 1 ? 10 : 5;
            $offset = ($page - 1) == 0 ? 0 : (10 + (($page - 2) * 5));

            $query = JadwalKegiatan::orderBy('tanggal_kegiatan')
                ->where('status', 'Belum');

            $total = $query->count();

            $data = $query
                ->skip($offset)
                ->take($limit)
                ->get()
                ->groupBy('tanggal_kegiatan');

            $htmlMobile = view('partials.home-mobile-wrapper', ['kegiatan' => $data])->render();
            $htmlDesktop = view('partials.home-desktop-wrapper', ['kegiatan' => $data])->render();

            return response()->json([
                'mobile' => $htmlMobile,
                'desktop' => $htmlDesktop,
                'hasMore' => ($offset + $limit) < $total
            ]);
        }

        return view('pages.welcome');
    }
}
