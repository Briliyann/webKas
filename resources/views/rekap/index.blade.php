<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Keuangan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6 relative">
  <div class="absolute top-4 left-6">
      <a href="/dashboard" class="text-blue-600 font-semibold hover:underline">
          ← Kembali 
      </a>
  </div>

  <h2 class="text-3xl font-semibold text-center mb-8 text-gray-800">Rekap Keuangan Bulanan</h2>
  <form method="GET" action="{{ url('/rekap') }}" class="max-w-5xl mx-auto mb-6 flex flex-wrap justify-center gap-4">
      <div>
          <select name="bulan" class="border border-gray-300 rounded-lg px-4 py-2">
              @foreach($bulanList as $key => $nama)
                  <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $nama }}</option>
              @endforeach
          </select>
      </div>
      <div>
          <select name="tahun" class="border border-gray-300 rounded-lg px-4 py-2">
              @foreach($tahunList as $t)
                  <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
              @endforeach
          </select>
      </div>
      <button type="submit" class="bg-blue-600 text-white rounded-lg px-4 py-2 hover:bg-blue-700 transition">
          Tampilkan
      </button>
  </form>

  @if($gaji)
  <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl p-6 overflow-x-auto">
      <table class="min-w-full border border-gray-300 text-sm">
          <thead class="bg-gray-100">
              <tr>
                  <th class="border px-3 py-2 text-left">Kategori</th>
                  <th class="border px-3 py-2 text-right">Persentase</th>
                  <th class="border px-3 py-2 text-right">Alokasi Awal</th>
                  <th class="border px-3 py-2 text-right">Total Pengeluaran</th>
                  <th class="border px-3 py-2 text-right">Sisa Saldo</th>
              </tr>
          </thead>
          <tbody>
              <tr class="odd:bg-white even:bg-gray-50">
                  <td class="border px-3 py-2 font-medium text-green-700">Living</td>
                  <td class="border px-3 py-2 text-right">{{ $pctLiving }}%</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($gaji->living) }}</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($totalLiving) }}</td>
                  <td class="border px-3 py-2 text-right font-semibold">Rp{{ number_format($sisaLiving) }}</td>
              </tr>
              <tr class="odd:bg-white even:bg-gray-50">
                  <td class="border px-3 py-2 font-medium text-yellow-700">Playing</td>
                  <td class="border px-3 py-2 text-right">{{ $pctPlaying }}%</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($gaji->playing) }}</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($totalPlaying) }}</td>
                  <td class="border px-3 py-2 text-right font-semibold">Rp{{ number_format($sisaPlaying) }}</td>
              </tr>
              <tr class="odd:bg-white even:bg-gray-50">
                  <td class="border px-3 py-2 font-medium text-blue-700">Saving</td>
                  <td class="border px-3 py-2 text-right">{{ $pctSaving }}%</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($gaji->saving) }}</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($totalSaving) }}</td>
                  <td class="border px-3 py-2 text-right font-semibold">Rp{{ number_format($sisaSaving) }}</td>
              </tr>
          </tbody>
          <tfoot class="bg-gray-100 font-semibold">
              <tr>
                  <td class="border px-3 py-2 text-right" colspan="2">Total Gaji</td>
                  <td class="border px-3 py-2 text-right" colspan="3">Rp{{ number_format($totalGaji, 0, ',', '.') }}</td>
              </tr>
              <tr>
                  <td class="border px-3 py-2 text-right" colspan="2">Total Pengeluaran</td>
                  <td class="border px-3 py-2 text-right" colspan="3">
                      Rp{{ number_format($totalLiving + $totalPlaying + $totalSaving, 0, ',', '.') }}
                  </td>
              </tr>
              <tr>
                  <td class="border px-3 py-2 text-right" colspan="2">Total Sisa Saldo</td>
                  <td class="border px-3 py-2 text-right text-green-700" colspan="3">
                      Rp{{ number_format($sisaLiving + $sisaPlaying + $sisaSaving, 0, ',', '.') }}
                  </td>
              </tr>
          </tfoot>
      </table>

      <p class="text-sm text-gray-500 mt-3">Periode: {{ $bulanList[$bulan] }} {{ $tahun }}</p>
  </div>

  <!-- Pengeluaran -->
  <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl p-6 mt-8">
      <h3 class="text-xl font-semibold text-gray-700 mb-3">Detail Pengeluaran</h3>
      <table class="min-w-full border border-gray-300 text-sm">
          <thead class="bg-gray-100">
              <tr>
                  <th class="border px-3 py-2">Tanggal</th>
                  <th class="border px-3 py-2">Kategori</th>
                  <th class="border px-3 py-2">Jumlah</th>
                  <th class="border px-3 py-2">Tipe</th>
              </tr>
          </thead>
          <tbody>
              @forelse($pengeluarans as $p)
              <tr class="odd:bg-white even:bg-gray-50">
                  <td class="border px-3 py-2">{{ $p->tanggal }} {{ $bulanList[$p->bulan] ?? '' }} {{ $p->tahun }}</td>
                  <td class="border px-3 py-2">{{ $p->kategori }}</td>
                  <td class="border px-3 py-2 text-right">Rp{{ number_format($p->jumlah) }}</td>
                  <td class="border px-3 py-2 text-center">{{ ucfirst($p->tipe) }}</td>
              </tr>
              @empty
              <tr>
                  <td colspan="4" class="text-center py-3 text-gray-500">Belum ada pengeluaran untuk bulan ini.</td>
              </tr>
              @endforelse
          </tbody>
      </table>
  </div>

  @else
  <div class="text-center text-gray-600 mt-10">
      <p>Belum ada data gaji untuk bulan {{ $bulanList[$bulan] }} {{ $tahun }}.</p>
  </div>
  @endif

</body>
</html>
