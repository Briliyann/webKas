<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Pengeluaran</title>
</head>
<body class="bg-gray-100 min-h-screen p-6">

      <div class="absolute top-4 left-6">
      <a href="/dashboard" class="text-blue-600 font-semibold hover:underline">
          ← Kembali 
      </a>
  </div>

    <h2 class="text-3xl font-semibold text-center mb-8 text-gray-800">Pengeluaran</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-6xl mx-auto">
        <!-- Form Input Pengeluaran -->
        <div class="bg-white shadow-lg rounded-xl p-10 ">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Input Pengeluaran</h3>

            @if(session('success'))
                <p class="text-green-600 text-center mb-4">{{ session('success') }}</p>
            @endif

            @if(session('error'))
                <p class="text-red-600 text-center mb-4 font-semibold">{{ session('error') }}</p>
            @endif


            <form method="POST" action="/pengeluaran" class="flex flex-col gap-4">
                @csrf
                <input type="text" name="kategori" placeholder="Kategori" required
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
                <input type="number" name="jumlah" placeholder="Jumlah" required
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
                
                <label class="font-medium text-gray-700">Pilih Sumber Pengeluaran:</label>
                <select name="tipe" required
                    class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Pilih Sumber --</option>
                    <option value="living">Living </option>
                    <option value="playing">Playing </option>
                    <option value="saving">Saving </option>
                </select>

                <button type="submit"
                    class="bg-blue-500 text-white rounded-lg px-4 py-2 hover:bg-blue-600 transition-colors">Simpan</button>
            </form>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Daftar Pengeluaran</h3>
            <div class="flex flex-col gap-4 max-h-[500px] overflow-y-auto pr-2">

    @foreach($pengeluaran as $item)
<div class="bg-white shadow-md rounded-xl p-4 border border-gray-200 relative">

    <div class="absolute top-3 right-3 flex gap-2">

        <button 
            onclick="openEditModal({{ $item->id }}, '{{ $item->kategori }}', {{ $item->jumlah }}, '{{ $item->tipe }}')"
            class="p-2 rounded-lg bg-yellow-100 hover:bg-yellow-200 transition"
            title="Edit">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-yellow-700" fill="none" 
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" 
                      d="M15.232 5.232l3.536 3.536M9 11l6-6m-2 8H7l-4 4v-6l10-10 6 6-10 10z" />
            </svg>
        </button>

        <form action="/pengeluaran/{{ $item->id }}" method="POST" 
              onsubmit="return confirm('Yakin ingin menghapus?')">
            @csrf
            @method('DELETE')
            <button class="p-2 rounded-lg bg-red-100 hover:bg-red-200 transition" title="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-700" fill="none" 
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m3 0H6m3-2h6" />
                </svg>
            </button>
        </form>

    </div>

    <p class="text-gray-700 font-medium">
        <strong>Tanggal:</strong> {{ $item->tanggal }} {{ $item->bulan }} {{ $item->tahun }}
    </p>

    <p class="text-gray-700">
        <strong>Kategori:</strong> {{ $item->kategori }}
    </p>

    <p class="text-gray-700">
        <strong>Jumlah:</strong> Rp{{ number_format($item->jumlah) }}
    </p>

    <p class="text-gray-700">
        <strong>Tipe:</strong> 
        <span class="
            @if($item->tipe == 'living') text-green-600 
            @elseif($item->tipe == 'playing') text-yellow-600
            @else text-blue-600 @endif
        ">
            {{ ucfirst($item->tipe) }}
        </span>
    </p>

</div>
@endforeach

</div>
        </div>
    </div>
</body>

<!-- MODAL EDIT -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg w-96 p-6">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Edit Pengeluaran</h3>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <input id="editKategori" type="text" name="kategori"
                class="border border-gray-300 rounded-lg px-3 py-2 w-full mb-3" required>

            <input id="editJumlah" type="number" name="jumlah"
                class="border border-gray-300 rounded-lg px-3 py-2 w-full mb-3" required>

            <select id="editTipe" name="tipe" 
                class="border border-gray-300 rounded-lg px-3 py-2 w-full mb-4" required>
                <option value="living">Living </option>
                <option value="playing">Playing </option>
                <option value="saving">Saving </option>
            </select>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">
                    Batal
                </button>
                <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, kategori, jumlah, tipe) {
    document.getElementById('editModal').classList.remove('hidden');

    document.getElementById('editKategori').value = kategori;
    document.getElementById('editJumlah').value = jumlah;
    document.getElementById('editTipe').value = tipe;

    document.getElementById('editForm').action = "/pengeluaran/" + id;
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>

</html>
