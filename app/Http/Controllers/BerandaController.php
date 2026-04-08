<?php

namespace App\Http\Controllers;

use App\Models\IkutKegiatan;
use App\Models\JadwalKegiatan;
use App\Models\Pengurus;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $page = $request->page ?? 1;
            $limit = $page == 1 ? 10 : 5;
            $offset = ($page - 1) == 0 ? 0 : (10 + (($page - 2) * 5));

            $now = now();

            $query = JadwalKegiatan::with([
                'sambutan',
                'ikutKegiatan.pengurus'
            ])
                ->where(function ($q) use ($now) {

                    $q->whereDate('tanggal_kegiatan', '>=', $now->startOfMonth())

                        ->orWhere(function ($sub) use ($now) {
                            $sub->whereDate('tanggal_kegiatan', '<', $now->startOfMonth())
                                ->where('status', 'Belum');
                        });
                })
                ->orderBy('tanggal_kegiatan');

            $total = $query->count();

            $data = $query
                ->skip($offset)
                ->take($limit)
                ->get()
                ->groupBy('tanggal_kegiatan');

            // ✅ FIX: kirim $data sebagai $kegiatan
            $htmlMobile = view('partials.mobile-wrapper', ['kegiatan' => $data])->render();
            $htmlDesktop = view('partials.desktop-wrapper', ['kegiatan' => $data])->render();

            return response()->json([
                'mobile' => $htmlMobile,
                'desktop' => $htmlDesktop,
                'hasMore' => ($offset + $limit) < $total
            ]);
        }

        // optional (biar tidak kosong saat awal load)
        $pengurus = Pengurus::all();

        return view('pages.beranda', compact('pengurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal_kegiatan' => 'required|date',
        ]);

        JadwalKegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'status' => 'Belum',
        ]);

        return redirect()->route('beranda')->with('toast_success', 'Berhasil tambah kegiatan');
    }

    public function update(Request $request, $id)
    {
        $kegiatan = JadwalKegiatan::findOrFail($id);

        if ($kegiatan->ikutKegiatan()->count() > 0) {
            return redirect()->back()->with('toast_error', 'Tidak bisa edit, sudah ada pengurus');
        }

        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal_kegiatan' => 'required|date',
        ]);

        $kegiatan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
        ]);

        return redirect()->route('beranda')->with('toast_success', 'Berhasil update kegiatan');
    }

    public function destroy($id)
    {
        JadwalKegiatan::findOrFail($id)->delete();

        return redirect()->route('beranda')->with('toast_success', 'Berhasil hapus');
    }

    public function selesai(Request $request, $id)
    {
        $kegiatan = JadwalKegiatan::findOrFail($id);

        $kegiatan->update([
            'status' => 'Selesai',
            'is_sambutan' => $request->sambutan_id
        ]);

        // 🔥 HAPUS dulu yang lama
        IkutKegiatan::where('jadwal_kegiatan_id', $kegiatan->id)->delete();

        // 🔥 SIMPAN ulang
        if ($request->pengurus) {
            foreach ($request->pengurus as $pengurusId) {
                IkutKegiatan::create([
                    'jadwal_kegiatan_id' => $kegiatan->id,
                    'pengurus_id' => $pengurusId,
                ]);
            }
        }

        return redirect()->route('beranda')->with('toast_success', 'Kegiatan disimpan');
    }
}
