<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aspirasi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex items-center justify-center bg-gray-50 overflow-hidden">
    <!-- LOGIN CARD -->
    <div class="relative z-10 glass-effect p-10 rounded-2xl shadow-2xl w-full max-w-md float-animation">

        <!-- Title -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold bg-blue-600 bg-clip-text text-transparent mb-2">
                Login Aspirasi
            </h2>
            <p class="text-gray-600 text-sm">Masuk untuk menyampaikan aspirasi Anda</p>
        </div>

        <!-- Error Message -->
        @if($errors->has('login'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg animate-pulse">
                <div class="flex items-center">
                    <p class="text-red-700 text-sm font-medium">{{ $errors->first('login') }}</p>
                </div>
            </div>
        @endif

        <!-- Form login -->
        <form action="/login" method="POST" class="space-y-6">
            @csrf

            <!-- Username Input -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <input type="text" name="username" oninput="this.value = this.value.replace(/\s+/g, '').toLowerCase()" autocapitalize="none" autocomplete="off" class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 input-focus outline-none" placeholder="Masukkan username" required>
                </div>
            </div>

            <!-- Password Input -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <input type="password" name="password" class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all duration-200 input-focus outline-none" placeholder="Masukkan password" required>
                </div>
            </div>

            <!-- Login Button -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-200 flex items-center justify-center space-x-2">
                <span>Masuk</span>
            </button>

             <div class="pt-4 text-center border-t border-gray-100">
                <p class="text-sm text-gray-600">
                    Belum punya akun?
                    <a href="/register" class="text-blue-600 font-bold hover:underline">Daftar di sini</a>
                </p>
            </div>
        </form>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-gray-600 text-sm">
                Sistem Aspirasi Siswa <span class="block text-xs text-gray-400 mt-1">© 2026 - Sekolah</span>
            </p>
        </div>
    </div>

</body>
</html>
