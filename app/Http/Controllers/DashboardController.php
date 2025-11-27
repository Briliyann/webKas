<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil data gaji terakhir
        $gajiTerakhir = Gaji::where('user_id', $userId)->latest()->first();

        // Total gaji user
        $totalGaji = Gaji::where('user_id', $userId)->sum('jumlah');

        // Total pengeluaran user
        $totalPengeluaran = Pengeluaran::where('user_id', $userId)->sum('jumlah');

        // Sisa saldo
        $sisaSaldo = $totalGaji - $totalPengeluaran;

        // Persentase terakhir (default 40-30-30 jika gaji terakhir tidak ada)
        $pctLiving = $gajiTerakhir->pct_living ?? 0;
        $pctPlaying = $gajiTerakhir->pct_playing ?? 0;
        $pctSaving = $gajiTerakhir->pct_saving ?? 0;

        // Nominal alokasi terakhir
        $living = $gajiTerakhir->living ?? 0;
        $playing = $gajiTerakhir->playing ?? 0;
        $saving = $gajiTerakhir->saving ?? 0;

        // Sisa saldo per kategori (ambil dari gaji terakhir)
        $sisaLiving = max(0, $living - Pengeluaran::where('user_id', $userId)->where('kategori','living')->sum('jumlah'));
        $sisaPlaying = max(0, $playing - Pengeluaran::where('user_id', $userId)->where('kategori','playing')->sum('jumlah'));
        $sisaSaving = max(0, $saving - Pengeluaran::where('user_id', $userId)->where('kategori','saving')->sum('jumlah'));

        return view('dashboard.index', compact(
            'totalGaji', 'totalPengeluaran', 'sisaSaldo',
            'pctLiving','pctPlaying','pctSaving',
            'living','playing','saving',
            'sisaLiving','sisaPlaying','sisaSaving'
        ));
    }
}
