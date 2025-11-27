<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pengeluaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="bg-white shadow-lg rounded-xl p-8 max-w-md w-full">
      <h2 class="text-2xl font-semibold mb-6 text-gray-800 text-center">Edit Pengeluaran</h2>

      <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}" method="POST" class="space-y-4">
          @csrf
          @method('PUT')

          <div>
              <label class="block text-gray-700 mb-1">Tanggal</label>
              <input type="number" name="tanggal" value="{{ $pengeluaran->tanggal }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
          </div>

          <div>
              <label class="block text-gray-700 mb-1">Bulan</label>
              <input type="text" name="bulan" value="{{ $pengeluaran->bulan }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
          </div>

          <div>
              <label class="block text-gray-700 mb-1">Tahun</label>
              <input type="number" name="tahun" value="{{ $pengeluaran->tahun }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
          </div>

          <div>
              <label class="block text-gray-700 mb-1">Kategori</label>
              <input type="text" name="kategori" value="{{ $pengeluaran->kategori }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
          </div>

          <div>
              <label class="block text-gray-700 mb-1">Jumlah</label>
              <input type="number" name="jumlah" value="{{ $pengeluaran->jumlah }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
          </div>

          <div>
              <label class="block text-gray-700 mb-1">Tipe</label>
              <select name="tipe" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
                  <option value="living" {{ $pengeluaran->tipe == 'living' ? 'selected' : '' }}>Living</option>
                  <option value="playing" {{ $pengeluaran->tipe == 'playing' ? 'selected' : '' }}>Playing</option>
                  <option value="saving" {{ $pengeluaran->tipe == 'saving' ? 'selected' : '' }}>Saving</option>
              </select>
          </div>

          <div class="flex justify-between mt-6">
              <a href="{{ url()->previous() }}" class="text-gray-600 hover:underline">Kembali</a>
              <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">Simpan</button>
          </div>
      </form>
  </div>
</body>
</html>
