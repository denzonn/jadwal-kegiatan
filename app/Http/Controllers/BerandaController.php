<?php

namespace App\Http\Controllers;

use App\Models\IkutKegiatan;
use App\Models\JadwalKegiatan;
use App\Models\Pengurus;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        $kegiatan = JadwalKegiatan::with([
            'sambutan',
            'ikutKegiatan.pengurus'
        ])
            ->orderBy('tanggal_kegiatan')
            ->get()
            ->groupBy('tanggal_kegiatan');

        $pengurus = Pengurus::all();

        return view('pages.beranda', compact('kegiatan', 'pengurus'));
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

    public function destroy($id)
    {
        JadwalKegiatan::findOrFail($id)->delete();

        return redirect()->route('beranda')->with('toast_success', 'Berhasil hapus');
    }

    public function selesai(Request $request, $id)
    {
        $kegiatan = JadwalKegiatan::findOrFail($id);

        // update status
        $kegiatan->update([
            'status' => 'Selesai',
            'is_sambutan' => $request->sambutan_id
        ]);

        // simpan pengurus yang ikut
        if ($request->pengurus) {
            foreach ($request->pengurus as $pengurusId) {
                IkutKegiatan::create([
                    'jadwal_kegiatan_id' => $kegiatan->id,
                    'pengurus_id' => $pengurusId,
                ]);
            }
        }

        return redirect()->route('beranda')->with('toast_success', 'Kegiatan selesai disimpan');
    }
}
