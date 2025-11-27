<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="flex bg-gray-100 min-h-screen font-sans">

<aside class="w-64 bg-blue-700 text-white flex flex-col justify-between">
  <div>
    <div class="p-6 text-2xl font-bold border-b border-blue-600">
      💰 Kas Budgeting
    </div>
    <nav class="mt-6">
      <a href="/dashboard" class="flex items-center px-6 py-3 bg-blue-600">📊 <span class="ml-3 font-medium">Dashboard</span></a>
      <a href="/gaji" class="flex items-center px-6 py-3 hover:bg-blue-600">💵 <span class="ml-3 font-medium">Input Gaji</span></a>
      <a href="/pengeluaran" class="flex items-center px-6 py-3 hover:bg-blue-600">📉 <span class="ml-3 font-medium">Pengeluaran</span></a>
      <a href="/rekap" class="flex items-center px-6 py-3 hover:bg-blue-600">📑 <span class="ml-3 font-medium">Rekap</span></a>
    </nav>
  </div>
  <div class="p-6 border-t border-blue-600">
    <a href="/logout" class="flex items-center text-red-200 hover:text-white transition">🚪 <span class="ml-2 font-medium">Logout</span></a>
  </div>
</aside>

<main class="flex-1 p-8">
  <div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <div class="flex items-center space-x-3">
      <span class="font-medium text-gray-700">{{ Auth::user()->name }}</span>
      <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" alt="User" class="w-10 h-10 rounded-full">
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-blue-500 text-white p-6 rounded-xl shadow-lg">
      <h3 class="text-sm opacity-80">Total Gaji</h3>
      <p class="text-2xl font-bold mt-2">Rp {{ number_format($totalGaji,0,',','.') }}</p>
    </div>
    <div class="bg-green-500 text-white p-6 rounded-xl shadow-lg">
      <h3 class="text-sm opacity-80">Total Pengeluaran</h3>
      <p class="text-2xl font-bold mt-2">Rp {{ number_format($totalPengeluaran,0,',','.') }}</p>
    </div>
    <div class="bg-purple-500 text-white p-6 rounded-xl shadow-lg">
      <h3 class="text-sm opacity-80">Sisa Saldo</h3>
      <p class="text-2xl font-bold mt-2">Rp {{ number_format($sisaSaldo,0,',','.') }}</p>
    </div>
    <div class="bg-orange-500 text-white p-6 rounded-xl shadow-lg">
      <h3 class="text-sm opacity-80">Persentase Terakhir</h3>
      <p class="text-lg font-semibold mt-2">Living {{ $pctLiving }}% | Playing {{ $pctPlaying }}% | Saving {{ $pctSaving }}%</p>
    </div>
  </div>

</main>

<script>
new Chart(document.getElementById('alokasiChart'), {
  type: 'doughnut',
  data: {
    labels: ['Living', 'Playing', 'Saving'],
    datasets: [{
      data: [{{ $living }}, {{ $playing }}, {{ $saving }}],
      backgroundColor: ['#22c55e','#f97316','#8b5cf6']
    }]
  }
});

new Chart(document.getElementById('sisaChart'), {
  type: 'bar',
  data: {
    labels: ['Living','Playing','Saving'],
    datasets: [{
      label: 'Sisa Saldo',
      data: [{{ $sisaLiving }}, {{ $sisaPlaying }}, {{ $sisaSaving }}],
      backgroundColor: ['#22c55e','#f97316','#8b5cf6']
    }]
  },
  options: { scales: { y: { beginAtZero:true } } }
});
</script>

</body>
</html>
