<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Input Gaji</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">

  <div class="absolute top-4 left-6">
    <a href="/dashboard" class="text-blue-600 font-semibold hover:underline">← Kembali</a>
  </div>

  <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-xl border border-gray-300">
    <h1 class="text-3xl font-bold text-center text-gray-800 py-6 border-b border-gray-300 bg-gray-50">
      Input Gaji Bulanan
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2">

      <div class="p-6 border-r border-gray-300">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Form Input</h2>

        @if(session('success'))
          <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center border border-green-300">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center border border-red-300">
            {{ session('error') }}
          </div>
        @endif

        <form method="POST" action="/gaji" class="w-full">
          @csrf

          <table class="w-full border border-gray-400 text-sm text-gray-800">
            <thead class="bg-gray-200 text-gray-700">
              <tr>
                <th class="border border-gray-400 px-3 py-2 text-left w-2/3">Keterangan</th>
                <th class="border border-gray-400 px-3 py-2 text-left w-1/3">Input</th>
              </tr>
            </thead>
            <tbody>
              <tr class="hover:bg-blue-50">
                <td class="border border-gray-300 px-3 py-2 font-medium">Jumlah Gaji</td>
                <td class="border border-gray-300 px-3 py-2">
                  <input type="number" name="jumlah" placeholder="Masukkan jumlah gaji" required
                    class="w-full px-2 py-1 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-sm">
                </td>
              </tr>

              <tr class="hover:bg-blue-50">
                <td class="border border-gray-300 px-3 py-2 font-medium">Persentase Living (%)</td>
                <td class="border border-gray-300 px-3 py-2">
                  <input type="number" name="pct_living" placeholder="0 - 100" min="0" max="100" required
                    class="w-full px-2 py-1 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 rounded-sm">
                </td>
              </tr>

              <tr class="hover:bg-blue-50">
                <td class="border border-gray-300 px-3 py-2 font-medium">Persentase Playing (%)</td>
                <td class="border border-gray-300 px-3 py-2">
                  <input type="number" name="pct_playing" placeholder="0 - 100" min="0" max="100" required
                    class="w-full px-2 py-1 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-500 rounded-sm">
                </td>
              </tr>

              <tr class="hover:bg-blue-50">
                <td class="border border-gray-300 px-3 py-2 font-medium">Persentase Saving (%)</td>
                <td class="border border-gray-300 px-3 py-2">
                  <input type="number" name="pct_saving" placeholder="0 - 100" min="0" max="100" required
                    class="w-full px-2 py-1 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-sm">
                </td>
              </tr>
            </tbody>
          </table>

          <div class="mt-5 text-center">
            <button type="submit"
              class="bg-blue-600 text-white font-semibold px-6 py-2 rounded shadow hover:bg-blue-700 transition">
               Simpan Gaji
            </button>
          </div>
        </form>
      </div>

      <!-- Kolom kanan - Detail Gaji -->
      <div class="p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-4"> Detail Gaji Terakhir</h2>

        @if($gaji ?? false)
          <table class="w-full border border-gray-400 text-sm text-gray-800">
            <tbody>
              <tr class="bg-gray-100">
                <td class="border border-gray-300 px-3 py-2 font-semibold">Nominal Gaji</td>
                <td class="border border-gray-300 px-3 py-2">Rp{{ number_format($gaji->jumlah, 0, ',', '.') }}</td>
              </tr>
              <tr>
                <td class="border border-gray-300 px-3 py-2 font-semibold">Tanggal</td>
                <td class="border border-gray-300 px-3 py-2">{{ $gaji->tanggal }}-{{ $gaji->bulan }}-{{ $gaji->tahun }}</td>
              </tr>
              <tr class="bg-gray-50">
                <td class="border border-gray-300 px-3 py-2 font-semibold">Living</td>
                <td class="border border-gray-300 px-3 py-2">Rp{{ number_format($gaji->living, 0, ',', '.') }} ({{ $gaji->pct_living }}%)</td>
              </tr>
              <tr class="bg-gray-50">
                <td class="border border-gray-300 px-3 py-2 font-semibold">Playing</td>
                <td class="border border-gray-300 px-3 py-2">Rp{{ number_format($gaji->playing, 0, ',', '.') }} ({{ $gaji->pct_playing }}%)</td>
              </tr>
              <tr class="bg-gray-50">
                <td class="border border-gray-300 px-3 py-2 font-semibold">Saving</td>
                <td class="border border-gray-300 px-3 py-2">Rp{{ number_format($gaji->saving, 0, ',', '.') }} ({{ $gaji->pct_saving }}%)</td>
              </tr>
            </tbody>
          </table>

          <div class="flex justify-end gap-3 mb-3">

     <div class="flex justify-end gap-3 mt-3">

    <!-- EDIT BUTTON -->
    <button
        onclick="openEditGajiModal(
            {{ $gaji->id }},
            {{ $gaji->jumlah }},
            {{ $gaji->pct_living }},
            {{ $gaji->pct_playing }},
            {{ $gaji->pct_saving }}
        )"
        class="p-2 rounded-full bg-yellow-50 hover:bg-yellow-100 transition shadow-sm border border-yellow-200"
        title="Edit Gaji">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-700"
             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16.862 3.487l3.651 3.651M4 20h4.75L20.5 8.25l-4.75-4.75L4 15.25V20z" />
        </svg>
    </button>

    <form action="/gaji/{{ $gaji->id }}" method="POST"
          onsubmit="return confirm('Hapus data gaji ini?')">
        @csrf
        @method('DELETE')

        <button
            class="p-2 rounded-full bg-red-50 hover:bg-red-100 transition shadow-sm border border-red-200"
            title="Hapus Gaji">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-700"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m3 0H6m3-2h6" />
            </svg>
        </button>
    </form>
</div>


          <p class="text-center text-sm text-gray-500 mt-4 italic">Data diperbarui otomatis setelah input gaji.</p>
        @else
          <div class="text-center py-10 text-gray-500 border border-dashed border-gray-300 rounded">
            Belum ada data gaji terakhir.
          </div>
        @endif
      </div>

    </div>
  </div>

  <!-- MODAL EDIT GAJI -->
<div id="editGajiModal" class="fixed inset-0 hidden bg-black bg-opacity-40 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
        <h2 class="text-xl font-bold mb-4 text-gray-700">Edit Gaji</h2>

        <form id="editGajiForm" method="POST">
            @csrf
            @method('PUT')

            <label class="font-medium">Jumlah Gaji</label>
            <input id="eg_jumlah" type="number" name="jumlah"
                class="w-full mb-3 border rounded px-3 py-2" required>

            <label class="font-medium">Living (%)</label>
            <input id="eg_living" type="number" name="pct_living"
                class="w-full mb-3 border rounded px-3 py-2" required>

            <label class="font-medium">Playing (%)</label>
            <input id="eg_playing" type="number" name="pct_playing"
                class="w-full mb-3 border rounded px-3 py-2" required>

            <label class="font-medium">Saving (%)</label>
            <input id="eg_saving" type="number" name="pct_saving"
                class="w-full mb-4 border rounded px-3 py-2" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeGajiModal()" 
                    class="px-4 py-2 bg-gray-300 rounded">Batal</button>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditGajiModal(id, jumlah, living, playing, saving){
    document.getElementById('editGajiModal').classList.remove('hidden');

    document.getElementById('eg_jumlah').value = jumlah;
    document.getElementById('eg_living').value = living;
    document.getElementById('eg_playing').value = playing;
    document.getElementById('eg_saving').value = saving;

    document.getElementById('editGajiForm').action = "/gaji/" + id;
}

function closeGajiModal(){
    document.getElementById('editGajiModal').classList.add('hidden');
}
</script>
</body>
</html>
