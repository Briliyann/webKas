<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pengeluaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

  @extends('layouts.app')

@section('content')
<h1>Tambah Pengeluaran</h1>

<form action="{{ route('pengeluaran.store') }}" method="POST">
    @csrf
    <div>
        <label>Tanggal</label>
        <input type="number" name="tanggal" required>
    </div>
    <div>
        <label>Bulan</label>
        <input type="number" name="bulan" required>
    </div>
    <div>
        <label>Tahun</label>
        <input type="number" name="tahun" required>
    </div>
    <div>
        <label>Kategori</label>
        <input type="text" name="kategori" required>
    </div>
    <div>
        <label>Jumlah</label>
        <input type="number" name="jumlah" required>
    </div>
    <div>
        <label>Tipe</label>
        <input type="text" name="tipe" required>
    </div>

    <button type="submit">Simpan</button>
</form>
@endsection

</body>
</html>
