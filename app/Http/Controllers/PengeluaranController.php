<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use App\Models\Gaji;
use Illuminate\Support\Facades\Auth;

class PengeluaranController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil semua pengeluaran user
        $pengeluaran = Pengeluaran::where('user_id', $userId)
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('pengeluaran.index', compact('pengeluaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric',
            'kategori' => 'required|string',
            'tipe' => 'required|string', // living/playing/saving
        ]);

        $userId = Auth::id();
        $bulan = now()->format('m');
        $tahun = now()->format('Y');

        // Ambil gaji bulan ini
        $gaji = Gaji::where('user_id', $userId)
                    ->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->latest()
                    ->first();

        if (!$gaji) {
            return back()->with('error', 'Anda belum mengisi gaji bulan ini!');
        }

        // Total pengeluaran kategori
        $totalPengeluaranKategori = Pengeluaran::where('user_id', $userId)
                        ->where('bulan', $bulan)
                        ->where('tahun', $tahun)
                        ->where('tipe', $request->tipe)
                        ->sum('jumlah');

        // Tentukan saldo berdasarkan kategori
        if ($request->tipe == "living") {
            $saldo = $gaji->living - $totalPengeluaranKategori;
        } elseif ($request->tipe == "playing") {
            $saldo = $gaji->playing - $totalPengeluaranKategori;
        } else {
            $saldo = $gaji->saving - $totalPengeluaranKategori;
        }
        // Cek saldo mencukupi atau tidak
        if ($request->jumlah > $saldo) {
            return back()->with('error', 'Saldo ' . $request->tipe . ' tidak mencukupi!');
        }

        // Jika cukup simpan pengeluaran
        $pengeluaran = new Pengeluaran();
        $pengeluaran->user_id = $userId;
        $pengeluaran->jumlah = $request->jumlah;
        $pengeluaran->kategori = $request->kategori;
        $pengeluaran->tipe = $request->tipe;
        $pengeluaran->tanggal = now()->format('d');
        $pengeluaran->bulan = $bulan;
        $pengeluaran->tahun = $tahun;
        $pengeluaran->save();

        return back()->with('success', 'Pengeluaran berhasil disimpan!');
    }

    public function update(Request $req, $id)
    {
        $p = Pengeluaran::findOrFail($id);
        $p->kategori = $req->kategori;
        $p->jumlah   = $req->jumlah;
        $p->tipe     = $req->tipe;
        $p->save();

        return redirect('/pengeluaran')->with('success', 'Pengeluaran berhasil diupdate');
    }

    public function destroy($id)
    {
        Pengeluaran::findOrFail($id)->delete();

        return redirect('/pengeluaran')->with('success', 'Pengeluaran berhasil dihapus');
    }
}
