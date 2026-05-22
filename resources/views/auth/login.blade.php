```html id="u2zx7v"
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Login - Perpustakaan</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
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
        class="relative w-full max-w-5xl rounded-3xl overflow-hidden border border-white/10 shadow-2xl grid grid-cols-1 lg:grid-cols-2 backdrop-blur-xl">

        <!-- LEFT SIDE -->
        <div
            class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-700 to-slate-950 p-12 text-white relative">

            <!-- Glow -->
            <div
                class="absolute top-10 right-10 w-52 h-52 bg-cyan-400/20 rounded-full blur-3xl">
            </div>

            <div class="relative z-10">

                <!-- Logo -->
                <div
                    class="w-16 h-16 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-md flex items-center justify-center text-3xl mb-8 shadow-lg">
                    📚
                </div>

                <!-- Title -->
                <h1 class="text-5xl font-bold leading-tight">
                    Sistem
                    Perpustakaan
                    Digital
                </h1>

                <p
                    class="mt-6 text-slate-300 text-lg leading-relaxed">
                    Platform modern untuk mengelola
                    buku, anggota, dan transaksi
                    perpustakaan dengan lebih cepat,
                    aman, dan profesional.
                </p>

            </div>

            <!-- Footer -->
            <div
                class="relative z-10 text-sm text-slate-400">
                © 2026 Digital Library
            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div
            class="bg-slate-950/80 backdrop-blur-xl p-8 lg:p-12 flex items-center">

            <div class="w-full">

                <!-- Mobile Logo -->
                <div class="lg:hidden flex justify-center mb-8">

                    <div
                        class="w-20 h-20 rounded-2xl bg-blue-600 flex items-center justify-center text-3xl shadow-lg text-white">
                        📚
                    </div>

                </div>

                <!-- Heading -->
                <div class="mb-8">

                    <p
                        class="text-blue-400 uppercase tracking-[3px] text-xs font-semibold mb-3">
                        Welcome Back
                    </p>

                    <h2
                        class="text-4xl font-bold text-white">
                        Login Account
                    </h2>

                    <p class="text-slate-400 mt-3">
                        Silakan login untuk masuk ke sistem
                    </p>

                </div>

                <!-- Alert Gagal -->
                @if(session('gagal'))
                <div
                    class="mb-5 bg-red-500/10 border border-red-500/20 text-red-300 px-4 py-3 rounded-xl">
                    {{ session('gagal') }}
                </div>
                @endif

                <!-- Alert Sukses -->
                @if(session('sukses'))
                <div
                    class="mb-5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-4 py-3 rounded-xl">
                    {{ session('sukses') }}
                </div>
                @endif

                <!-- Form -->
                <form action="/proses-login"
                    method="POST"
                    class="space-y-5">

                    @csrf

                    <!-- Email -->
                    <div>

                        <label
                            class="block mb-2 text-sm font-medium text-slate-300">
                            Email
                        </label>

                        <input type="email"
                            name="email"
                            placeholder="Masukkan email"
                            required
                            class="w-full bg-slate-900 border border-slate-700 text-white placeholder:text-slate-500 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">

                    </div>

                    <!-- Password -->
                    <div>

                        <label
                            class="block mb-2 text-sm font-medium text-slate-300">
                            Password
                        </label>

                        <input type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="w-full bg-slate-900 border border-slate-700 text-white placeholder:text-slate-500 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">

                    </div>

                    <!-- Remember -->
                    <div
                        class="flex items-center justify-between text-sm">

                        <label
                            class="flex items-center gap-2 text-slate-400">

                            <input type="checkbox"
                                class="rounded border-slate-600 bg-slate-800 text-blue-500">

                            Remember me

                        </label>

                        <a href="#"
                            class="text-blue-400 hover:text-cyan-300 transition duration-300">
                            Lupa password?
                        </a>

                    </div>

                    <!-- BUTTON LOGIN -->
                    <button type="submit"
                        class="group relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 p-[1px] transition-all duration-300 hover:scale-[1.02] hover:shadow-[0_10px_30px_rgba(59,130,246,0.35)] active:scale-[0.98]">

                        <!-- Glow -->
                        <span
                            class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-blue-500 opacity-0 blur-xl transition duration-500 group-hover:opacity-40">
                        </span>

                        <!-- Content -->
                        <span
                            class="relative flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-4 py-3 font-semibold text-white transition-all duration-300 group-hover:bg-transparent">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14m-7-7l7 7-7 7" />

                            </svg>

                            Login

                        </span>

                    </button>

                </form>

                <!-- Register -->
                <p
                    class="mt-6 text-center text-slate-400 text-sm">

                    Belum punya akun?

                    <a href="/register"
                        class="relative inline-flex items-center font-semibold text-blue-400 transition-all duration-300 hover:text-cyan-300 group">

                        Register

                        <!-- Underline Animation -->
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