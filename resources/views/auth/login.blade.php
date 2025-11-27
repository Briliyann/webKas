<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-500 min-h-screen flex items-center justify-center">


    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-indigo-700 mb-6"> Login </h2>

        @if(session('error'))
            <p class="bg-red-100 text-red-700 p-2 rounded text-center mb-4">
                {{ session('error') }}
            </p>
        @endif

        <form method="POST" action="/login" class="space-y-4">
            @csrf
            <div>
                <label class="block font-semibold text-gray-700">Email</label>
                <input type="email" name="email" placeholder="Masukkan email"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Password</label>
                <input type="password" name="password" placeholder="Masukkan password"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition duration-200">
                Masuk
            </button>
        </form>

        <p class="text-center text-gray-600 text-sm mt-5">
            Belum punya akun?
            <a href="/register" class="text-indigo-600 hover:underline font-medium">Daftar Sekarang</a>
        </p>
    </div>

</body>
</html>
