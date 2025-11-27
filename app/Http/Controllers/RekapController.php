<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('m'));
        $tahun = $request->get('tahun', now()->format('Y'));

        $gaji = Gaji::where('user_id', Auth::id())
                    ->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->latest()
                    ->first();

        $pengeluarans = Pengeluaran::where('user_id', Auth::id())
                        ->where('bulan', $bulan)
                        ->where('tahun', $tahun)
                        ->get();

        // Jika ada data gaji, hitung otomatis persentasenya
        if ($gaji) {
            $totalGaji = $gaji->jumlah;

            // Hitung persentase berdasar nilai living/playing/saving
            $pctLiving = round(($gaji->living / $totalGaji) * 100, 1);
            $pctPlaying = round(($gaji->playing / $totalGaji) * 100, 1);
            $pctSaving = round(($gaji->saving / $totalGaji) * 100, 1);
        } else {
            $totalGaji = 0;
            $pctLiving = $pctPlaying = $pctSaving = 0;
        }

        // Total pengeluaran per kategori
        $totalLiving = $pengeluarans->where('tipe', 'living')->sum('jumlah');
        $totalPlaying = $pengeluarans->where('tipe', 'playing')->sum('jumlah');
        $totalSaving = $pengeluarans->where('tipe', 'saving')->sum('jumlah');

        // Hitung sisa saldo
        $sisaLiving = $gaji ? max(0, $gaji->living - $totalLiving) : 0;
        $sisaPlaying = $gaji ? max(0, $gaji->playing - $totalPlaying) : 0;
        $sisaSaving = $gaji ? max(0, $gaji->saving - $totalSaving) : 0;


        // Dropdown bulan & tahun
        $bulanList = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $tahunList = range(date('Y') - 3, date('Y') + 1);

        return view('rekap.index', compact(
            'gaji', 'pengeluarans', 'totalLiving', 'totalPlaying', 'totalSaving',
            'sisaLiving', 'sisaPlaying', 'sisaSaving',
            'bulan', 'tahun', 'bulanList', 'tahunList',
            'totalGaji', 'pctLiving', 'pctPlaying', 'pctSaving'
        ));
    }
}
