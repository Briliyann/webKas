<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use Illuminate\Support\Facades\Auth;

class GajiController extends Controller
{
   public function index()
{
    $bulan = now()->format('m');
    $tahun = now()->format('Y');

    $gaji = Gaji::where('user_id', Auth::id())
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->latest()
                ->first();

    return view('gaji.index', compact('gaji'));
}

    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric',
            'pct_living' => 'required|numeric|min:0|max:100',
            'pct_playing' => 'required|numeric|min:0|max:100',
            'pct_saving' => 'required|numeric|min:0|max:100',
        ]);

        //  total persentase = 100%
        $totalPct = $request->pct_living + $request->pct_playing + $request->pct_saving;
        if($totalPct != 100){
            return back()->with('error','Total persentase harus 100%');
        }

        $gaji = new Gaji();
        $gaji->user_id = Auth::id();
        $gaji->jumlah = $request->jumlah;

        // simpan persentase
        $gaji->pct_living = $request->pct_living;
        $gaji->pct_playing = $request->pct_playing;
        $gaji->pct_saving = $request->pct_saving;

        // hitung nominal tiap kategori
        $gaji->living = $request->jumlah * $request->pct_living / 100;
        $gaji->playing = $request->jumlah * $request->pct_playing / 100;
        $gaji->saving = $request->jumlah * $request->pct_saving / 100;

        $gaji->tanggal = now()->format('d');
        $gaji->bulan = now()->format('m');
        $gaji->tahun = now()->format('Y');
        $gaji->save();

        return back()->with('success','Gaji berhasil disimpan!')->with('gaji', $gaji);
    }

    public function update(Request $req, $id)
{
    $gaji = Gaji::findOrFail($id);

    $gaji->jumlah = $req->jumlah;
    $gaji->pct_living = $req->pct_living;
    $gaji->pct_playing = $req->pct_playing;
    $gaji->pct_saving = $req->pct_saving;

    // hitung ulang alokasi
    $gaji->living = $req->jumlah * ($req->pct_living / 100);
    $gaji->playing = $req->jumlah * ($req->pct_playing / 100);
    $gaji->saving = $req->jumlah * ($req->pct_saving / 100);

    $gaji->save();

    return redirect('/gaji')->with('success', 'Gaji berhasil diperbarui');
}

public function destroy($id)
{
    Gaji::findOrFail($id)->delete();

    return redirect('/gaji')->with('success', 'Data gaji berhasil dihapus');
}

}
