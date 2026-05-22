<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Register - Perpustakaan</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            overflow: hidden;
        }
    </style>

</head>

<body
    class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 flex items-center justify-center p-5">

    <!-- Background Blur -->
    <div
        class="absolute top-0 left-0 w-72 h-72 bg-blue-600/20 blur-3xl rounded-full">
    </div>

    <div
        class="absolute bottom-0 right-0 w-72 h-72 bg-cyan-500/20 blur-3xl rounded-full">
    </div>

    <!-- Container -->
    <div
        class="relative w-full max-w-5xl overflow-hidden rounded-3xl border border-white/10 shadow-2xl grid grid-cols-1 lg:grid-cols-2 backdrop-blur-xl">

        <!-- LEFT -->
        <div
            class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-700 to-slate-950 p-12 text-white relative">

            <!-- Glow -->
            <div
                class="absolute top-10 right-10 w-56 h-56 bg-cyan-400/20 rounded-full blur-3xl">
            </div>

            <div class="relative z-10">

                <!-- Logo -->
                <div
                    class="w-16 h-16 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-md flex items-center justify-center shadow-lg mb-8">

                    <i class="ri-book-3-line text-3xl"></i>

                </div>

                <!-- Text -->
                <h1 class="text-5xl font-bold leading-tight">
                    Register
                    Petugas
                    Perpustakaan
                </h1>

                <p
                    class="mt-6 text-slate-300 text-lg leading-relaxed">

                    Buat akun baru untuk mengakses
                    sistem perpustakaan digital
                    dengan aman dan modern.

                </p>

            </div>

            <!-- Footer -->
            <div
                class="relative z-10 text-sm text-slate-400">

                © 2026 Digital Library System

            </div>

        </div>

        <!-- RIGHT -->
        <div
            class="bg-slate-950/80 backdrop-blur-xl p-8 lg:p-12 flex items-center">

            <div class="w-full">

                <!-- Mobile Logo -->
                <div class="lg:hidden flex justify-center mb-8">

                    <div
                        class="w-20 h-20 rounded-2xl bg-blue-600 flex items-center justify-center shadow-lg">

                        <i class="ri-book-3-line text-4xl text-white"></i>

                    </div>

                </div>

                <!-- Heading -->
                <div class="mb-8">

                    <p
                        class="text-blue-400 uppercase tracking-[3px] text-xs font-semibold mb-3">
                        Create Account
                    </p>

                    <h2
                        class="text-4xl font-bold text-white">
                        Register
                    </h2>

                    <p class="text-slate-400 mt-3">
                        Silakan isi data untuk membuat akun
                    </p>

                </div>

                <!-- Error -->
                @if ($errors->any())

                <div
                    class="mb-5 bg-red-500/10 border border-red-500/20 rounded-2xl p-4">

                    <div class="flex items-center gap-2 mb-3">

                        <i class="ri-error-warning-line text-red-400 text-lg"></i>

                        <h4 class="font-semibold text-red-300">
                            Terjadi Kesalahan
                        </h4>

                    </div>

                    <ul class="space-y-2 text-sm text-red-200">

                        @foreach ($errors->all() as $error)

                        <li class="flex items-start gap-2">

                            <i class="ri-close-circle-line mt-[2px]"></i>

                            <span>{{ $error }}</span>

                        </li>

                        @endforeach

                    </ul>

                </div>

                @endif

                <!-- Form -->
                <form action="/proses-register"
                    method="POST"
                    class="space-y-5">

                    @csrf

                    <!-- Nama -->
                    <div>

                        <label
                            class="block mb-2 text-sm font-medium text-slate-300">

                            Nama Lengkap

                        </label>

                        <div class="relative">

                            <i
                                class="ri-user-3-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                            </i>

                            <input type="text"
                                name="name"
                                placeholder="Masukkan nama lengkap"
                                required
                                class="w-full bg-slate-900 border border-slate-700 text-white placeholder:text-slate-500 pl-12 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">

                        </div>

                    </div>

                    <!-- Email -->
                    <div>

                        <label
                            class="block mb-2 text-sm font-medium text-slate-300">

                            Email

                        </label>

                        <div class="relative">

                            <i
                                class="ri-mail-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                            </i>

                            <input type="email"
                                name="email"
                                placeholder="Masukkan email"
                                required
                                class="w-full bg-slate-900 border border-slate-700 text-white placeholder:text-slate-500 pl-12 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">

                        </div>

                    </div>

                    <!-- Password -->
                    <div>

                        <label
                            class="block mb-2 text-sm font-medium text-slate-300">

                            Password

                        </label>

                        <div class="relative">

                            <i
                                class="ri-lock-2-line absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                            </i>

                            <input type="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                                class="w-full bg-slate-900 border border-slate-700 text-white placeholder:text-slate-500 pl-12 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">

                        </div>

                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="group relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 p-[1px] transition-all duration-300 hover:scale-[1.02] hover:shadow-[0_10px_30px_rgba(59,130,246,0.35)] active:scale-[0.98]">

                        <!-- Glow -->
                        <span
                            class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-blue-500 opacity-0 blur-xl transition duration-500 group-hover:opacity-40">
                        </span>

                        <!-- Content -->
                        <span
                            class="relative flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-4 py-3 font-semibold text-white transition-all duration-300 group-hover:bg-transparent">

                            <i
                                class="ri-user-add-line text-lg transition-transform duration-300 group-hover:translate-x-1">
                            </i>

                            Register Account

                        </span>

                    </button>

                </form>

                <!-- Login -->
                <p
                    class="mt-6 text-center text-slate-400 text-sm">

                    Sudah punya akun?

                    <a href="/"
                        class="relative inline-flex items-center font-semibold text-blue-400 transition-all duration-300 hover:text-cyan-300 group">

                        Login

                        <span
                            class="absolute -bottom-1 left-0 h-[2px] w-0 bg-gradient-to-r from-blue-400 to-cyan-300 transition-all duration-300 group-hover:w-full">
                        </span>

                    </a>

                </p>

            </div>

        </div>

    </div>

</body>

</html>