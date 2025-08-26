<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Konsultasi Akademik</title>
    <link rel="stylesheet" href="{{ asset('../tailwind/output.css') }}">
</head>
<body class="min-h-screen bg-white flex items-center justify-center px-4">

<div class="w-full max-w-md bg-gradient-to-br from-[#4B1D95] to-[#5B3FC1] p-6 rounded-3xl shadow-2xl space-y-6 text-white">
    <!-- Logo -->
    <div class="flex justify-center">
        <img src="{{ asset('images/logoapp.png') }}" alt="Konsultasi Akademik" class="w-24 h-24 rounded-full shadow-lg bg-white p-2" />
    </div>

    <!-- Heading -->
    <h2 class="text-2xl font-bold text-center">Selamat Datang Konsultasi Akademik</h2>

    <!-- Error Message -->
    @if ($errors->any())
        <p class="text-red-300 text-sm text-center">{{ $errors->first() }}</p>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
        @csrf
        <div>
            <label for="login" class="block text-sm font-medium text-white mb-1">Login (NIM atau Email)</label>
            <input type="text" id="login" name="login" required
                   class="w-full px-4 py-2 text-sm rounded-xl bg-white text-gray-800 border-none focus:ring-2 focus:ring-[#FF6A00] focus:outline-none transition" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-white mb-1">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full px-4 py-2 text-sm rounded-xl bg-white text-gray-800 border-none focus:ring-2 focus:ring-[#FF6A00] focus:outline-none transition" />
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full bg-[#FF6A00] hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition duration-200 shadow">
                Masuk
            </button>
        </div>
    </form>

    <p class="text-center text-sm text-white/80">Belum punya akun? <a href="#" class="text-[#FF6A00] hover:underline">Daftar</a></p>
</div>

</body>
</html>
